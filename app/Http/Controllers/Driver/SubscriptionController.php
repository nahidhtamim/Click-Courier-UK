<?php

namespace App\Http\Controllers\Driver;

use App\Http\Controllers\Controller;
use App\Mail\SubscriptionCancelled;
use App\Mail\SubscriptionPurchased;
use App\Models\Plan;
use App\Models\Subscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class SubscriptionController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $activeSubscription = $user->activeSubscription?->load('plan');
        $subscriptions = $user->subscriptions()->with('plan')->latest()->get();
        $plans = Plan::where('is_active', true)->get();

        return view('driver.subscription', compact('user', 'activeSubscription', 'subscriptions', 'plans'));
    }

    public function cancel(Request $request, Subscription $subscription)
    {
        if ($subscription->user_id !== $request->user()->id) {
            abort(403);
        }

        if ($subscription->status !== 'active') {
            return back()->with('error', 'This subscription is not active.');
        }

        $subscription->update(['status' => 'cancelled']);

        try {
            Mail::to($request->user()->email)->send(new SubscriptionCancelled($request->user(), $subscription));
        } catch (\Exception $e) {
            // Don't block cancellation if email fails
        }

        return back()->with('success', 'Subscription cancelled successfully.');
    }

    public function buy(Request $request)
    {
        $validated = $request->validate([
            'plan_id' => 'required|exists:plans,id',
        ]);

        $user = $request->user();

        // Check if user already has an active subscription
        if ($user->activeSubscription) {
            return back()->with('error', 'You already have an active subscription. Please cancel it first before purchasing a new one.');
        }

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
                'success_url' => route('subscription.buy.success') . '?session_id={CHECKOUT_SESSION_ID}&plan_id=' . $plan->id,
                'cancel_url' => route('subscription') . '?cancelled=1',
                'customer_email' => $user->email,
                'metadata' => [
                    'user_id' => $user->id,
                    'plan_id' => $plan->id,
                ],
            ]);

            return redirect($checkout->url);
        }

        // Dev mode: create subscription directly
        $subscription = Subscription::create([
            'user_id' => $user->id,
            'plan_id' => $plan->id,
            'status' => 'active',
            'amount_paid' => $plan->price,
            'starts_at' => now(),
            'ends_at' => now()->addMonths($plan->duration_months),
            'auto_renew' => $user->auto_renew,
            'plan_name_snapshot' => $plan->name,
            'plan_price_snapshot' => $plan->price,
            'plan_commission_snapshot' => $plan->commission_rate,
            'plan_duration_snapshot' => $plan->duration_months,
        ]);

        try {
            Mail::to($user->email)->send(new SubscriptionPurchased($user, $plan, $subscription));
        } catch (\Exception $e) {
            // Don't block purchase if email fails
        }

        return redirect()->route('subscription')->with('success', 'Subscription purchased successfully!');
    }

    public function buySuccess(Request $request)
    {
        $sessionId = $request->query('session_id');
        $planId = $request->query('plan_id');

        if (!$sessionId || !$planId) {
            return redirect()->route('subscription')->with('error', 'Invalid payment session.');
        }

        $user = $request->user();
        $plan = Plan::findOrFail($planId);

        // Verify payment with Stripe
        if (config('stripe.secret')) {
            \Stripe\Stripe::setApiKey(config('stripe.secret'));
            $session = \Stripe\Checkout\Session::retrieve($sessionId);

            if ($session->payment_status !== 'paid') {
                return redirect()->route('subscription')->with('error', 'Payment was not completed.');
            }
        }

        // Prevent duplicate subscription
        if (!$user->activeSubscription) {
            $subscription = Subscription::create([
                'user_id' => $user->id,
                'plan_id' => $plan->id,
                'stripe_checkout_session_id' => $sessionId,
                'status' => 'active',
                'amount_paid' => $plan->price,
                'starts_at' => now(),
                'ends_at' => now()->addMonths($plan->duration_months),
                'auto_renew' => $user->auto_renew,
                'plan_name_snapshot' => $plan->name,
                'plan_price_snapshot' => $plan->price,
                'plan_commission_snapshot' => $plan->commission_rate,
                'plan_duration_snapshot' => $plan->duration_months,
            ]);

            try {
                Mail::to($user->email)->send(new SubscriptionPurchased($user, $plan, $subscription));
            } catch (\Exception $e) {
                // Don't block purchase if email fails
            }
        }

        return redirect()->route('subscription')->with('success', 'Subscription purchased successfully!');
    }

    public function invoice(Request $request, Subscription $subscription)
    {
        if ($subscription->user_id !== $request->user()->id) {
            abort(403);
        }

        $user = $request->user();
        $subscription->load('plan');

        return view('driver.invoice', compact('user', 'subscription'));
    }
}
