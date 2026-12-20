<?php

namespace App\Http\Controllers\Driver;

use App\Http\Controllers\Controller;
use App\Mail\SubscriptionCancelled;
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

            $checkout = \Stripe\Checkout\Session::create([
                'payment_method_types' => ['card'],
                'line_items' => [$plan->stripeLineItem()],
                'mode' => 'payment',
                'success_url' => route('subscription.buy.success') . '?session_id={CHECKOUT_SESSION_ID}',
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
        Subscription::startFor($user, $plan)->sendConfirmation();

        return redirect()->route('subscription')->with('success', 'Subscription purchased successfully!');
    }

    public function buySuccess(Request $request)
    {
        $sessionId = $request->query('session_id');

        if (!is_string($sessionId) || $sessionId === '' || !config('stripe.secret')) {
            return redirect()->route('subscription')->with('error', 'Invalid payment session.');
        }

        try {
            \Stripe\Stripe::setApiKey(config('stripe.secret'));
            $session = \Stripe\Checkout\Session::retrieve($sessionId);
        } catch (\Exception $e) {
            report($e);
            return redirect()->route('subscription')->with('error', "We couldn't confirm your payment yet. If you were charged, your plan will appear here shortly.");
        }

        // The session must belong to the person who is logged in
        if ((string) ($session->metadata->user_id ?? '') !== (string) $request->user()->id) {
            return redirect()->route('subscription')->with('error', 'Invalid payment session.');
        }

        if (!Subscription::fulfilCheckout($session)) {
            return redirect()->route('subscription')->with('error', 'Payment was not completed.');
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
