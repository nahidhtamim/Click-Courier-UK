<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\PendingRegistration;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Mail\WelcomeEmail;

class RegisterController extends Controller
{
    public function showRegistrationForm(Request $request)
    {
        $plans = Plan::where('is_active', true)->get();
        $selectedPlan = $request->query('plan', 'standard');

        return view('auth.register', compact('plans', 'selectedPlan'));
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email|unique:pending_registrations,email',
            'password' => 'required|min:8|confirmed',
            'phone' => 'nullable|string|max:50',
            'driving_licence_front' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'driving_licence_back' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'insurance_document' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'plan_id' => 'required|exists:plans,id',
            'auto_renew' => 'boolean',
        ]);

        $uuid = Str::uuid()->toString();

        // Store files in private pending directory
        $licenceFront = $request->file('driving_licence_front')->store("pending/{$uuid}", 'local');
        $licenceBack = $request->file('driving_licence_back')->store("pending/{$uuid}", 'local');
        $insurance = $request->file('insurance_document')->store("pending/{$uuid}", 'local');

        // Create pending registration
        $pending = PendingRegistration::create([
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'phone' => $validated['phone'] ?? null,
            'driving_licence_front' => $licenceFront,
            'driving_licence_back' => $licenceBack,
            'insurance_document' => $insurance,
            'plan_id' => $validated['plan_id'],
            'auto_renew' => $request->boolean('auto_renew'),
            'expires_at' => now()->addHours(24),
        ]);

        $plan = Plan::findOrFail($validated['plan_id']);

        // Create Stripe Checkout Session
        if (config('stripe.secret')) {
            \Stripe\Stripe::setApiKey(config('stripe.secret'));

            $lineItems = [];

            if ($plan->stripe_price_id) {
                $lineItems[] = [
                    'price' => $plan->stripe_price_id,
                    'quantity' => 1,
                ];
            } else {
                // Fallback: create price on the fly if no stripe_price_id set
                $lineItems[] = [
                    'price_data' => [
                        'currency' => 'gbp',
                        'product_data' => [
                            'name' => $plan->name,
                            'description' => $plan->tagline,
                        ],
                        'unit_amount' => (int) ($plan->price * 100),
                    ],
                    'quantity' => 1,
                ];
            }

            $checkout = \Stripe\Checkout\Session::create([
                'payment_method_types' => ['card'],
                'line_items' => $lineItems,
                'mode' => 'payment',
                'success_url' => route('register.success') . '?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url' => route('register.cancel') . '?session_id={CHECKOUT_SESSION_ID}',
                'customer_email' => $validated['email'],
                'metadata' => [
                    'pending_registration_id' => $pending->id,
                ],
            ]);

            $pending->update(['stripe_checkout_session_id' => $checkout->id]);

            return redirect($checkout->url);
        }

        // If Stripe is not configured (dev mode), create user directly
        return $this->createUserFromPending($pending);
    }

    public function handleStripeSuccess(Request $request)
    {
        $sessionId = $request->query('session_id');

        if (!$sessionId) {
            return redirect()->route('register')->with('error', 'Invalid payment session.');
        }

        $pending = PendingRegistration::where('stripe_checkout_session_id', $sessionId)->first();

        if (!$pending) {
            return redirect()->route('register')->with('error', 'Registration not found.');
        }

        // Verify payment with Stripe
        if (config('stripe.secret')) {
            \Stripe\Stripe::setApiKey(config('stripe.secret'));
            $session = \Stripe\Checkout\Session::retrieve($sessionId);

            if ($session->payment_status !== 'paid') {
                return redirect()->route('register')->with('error', 'Payment was not completed.');
            }
        }

        return $this->createUserFromPending($pending, $sessionId);
    }

    public function handleStripeCancel(Request $request)
    {
        $sessionId = $request->query('session_id');

        if ($sessionId) {
            $pending = PendingRegistration::where('stripe_checkout_session_id', $sessionId)->first();
            if ($pending) {
                // Clean up files
                Storage::disk('local')->deleteDirectory('pending/' . dirname($pending->driving_licence_front));
                $pending->delete();
            }
        }

        return redirect()->route('register')->with('error', 'Payment was cancelled. Please try again.');
    }

    public function handleWebhook(Request $request)
    {
        $payload = $request->getContent();
        $sigHeader = $request->header('Stripe-Signature');

        try {
            $event = \Stripe\Webhook::constructEvent(
                $payload,
                $sigHeader,
                config('stripe.webhook_secret')
            );
        } catch (\Exception $e) {
            return response('Invalid signature', 400);
        }

        if ($event->type === 'checkout.session.completed') {
            $session = $event->data->object;
            $pendingId = $session->metadata->pending_registration_id ?? null;

            if ($pendingId) {
                $pending = PendingRegistration::find($pendingId);
                if ($pending && !User::where('email', $pending->email)->exists()) {
                    $this->createUserFromPending($pending, $session->id);
                }
            }
        }

        return response('OK', 200);
    }

    protected function createUserFromPending(PendingRegistration $pending, ?string $sessionId = null)
    {
        $plan = $pending->plan;

        // Create user
        $user = User::create([
            'name' => $pending->first_name . ' ' . $pending->last_name,
            'first_name' => $pending->first_name,
            'last_name' => $pending->last_name,
            'email' => $pending->email,
            'password' => $pending->password,
            'phone' => $pending->phone,
            'status' => 'pending',
            'auto_renew' => $pending->auto_renew,
        ]);

        // Move files from pending to permanent storage
        $userDir = "drivers/{$user->id}";
        $files = ['driving_licence_front', 'driving_licence_back', 'insurance_document'];

        foreach ($files as $field) {
            $oldPath = $pending->$field;
            $extension = pathinfo($oldPath, PATHINFO_EXTENSION);
            $newPath = "{$userDir}/{$field}.{$extension}";

            if (Storage::disk('local')->exists($oldPath)) {
                Storage::disk('local')->move($oldPath, $newPath);
            }

            $user->$field = $newPath;
        }
        $user->save();

        // Clean up pending directory
        $pendingDir = dirname($pending->driving_licence_front);
        Storage::disk('local')->deleteDirectory($pendingDir);

        // Create subscription with plan snapshots
        Subscription::create([
            'user_id' => $user->id,
            'plan_id' => $plan->id,
            'stripe_checkout_session_id' => $sessionId,
            'status' => 'active',
            'amount_paid' => $plan->price,
            'starts_at' => now(),
            'ends_at' => now()->addMonths($plan->duration_months),
            'auto_renew' => $pending->auto_renew,
            'plan_name_snapshot' => $plan->name,
            'plan_price_snapshot' => $plan->price,
            'plan_commission_snapshot' => $plan->commission_rate,
            'plan_duration_snapshot' => $plan->duration_months,
        ]);

        // Delete pending registration
        $pending->delete();

        // Send welcome email
        try {
            Mail::to($user->email)->send(new WelcomeEmail($user, $plan));
        } catch (\Exception $e) {
            // Don't block registration if email fails
        }

        // Log user in
        Auth::login($user);

        return redirect()->route('dashboard')->with('success', 'Welcome! Your account has been created successfully.');
    }
}
