<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PlanController extends Controller
{
    public function index()
    {
        $plans = Plan::withCount('subscriptions')->get();
        return view('admin.plans.index', compact('plans'));
    }

    public function create()
    {
        return view('admin.plans.create');
    }

    public function store(Request $request)
    {
        $validated = $this->validatePlan($request);
        $validated['slug'] = $this->uniqueSlug($validated['name']);
        $validated['is_popular'] = $request->boolean('is_popular');
        $validated['is_active'] = $request->boolean('is_active');
        $validated['features'] = array_values(array_filter($request->input('features', [])));

        $plan = Plan::create($validated);

        // Sync to Stripe
        $stripeError = $this->syncPlanToStripe($plan);

        $message = 'Plan created successfully.';
        if ($stripeError) {
            $message .= " Warning: Stripe sync failed — {$stripeError}";
        }

        return redirect()->route('admin.plans.index')->with('success', $message);
    }

    public function edit(Plan $plan)
    {
        return view('admin.plans.edit', compact('plan'));
    }

    public function update(Request $request, Plan $plan)
    {
        $validated = $this->validatePlan($request);
        $validated['is_popular'] = $request->boolean('is_popular');
        $validated['is_active'] = $request->boolean('is_active');
        $validated['features'] = array_values(array_filter($request->input('features', [])));

        $plan->update($validated);

        // Sync to Stripe (creates new price if price changed)
        $stripeError = $this->syncPlanToStripe($plan);

        $message = 'Plan updated successfully.';
        if ($stripeError) {
            $message .= " Warning: Stripe sync failed — {$stripeError}";
        }

        return redirect()->route('admin.plans.index')->with('success', $message);
    }

    public function destroy(Plan $plan)
    {
        // Don't delete if plan has active subscriptions
        if ($plan->subscriptions()->where('status', 'active')->exists()) {
            return back()->with('error', 'Cannot delete a plan with active subscriptions. Deactivate it instead.');
        }

        // Past payments and unfinished registrations still refer to the plan
        if ($plan->subscriptions()->exists() || $plan->pendingRegistrations()->exists()) {
            return back()->with('error', 'This plan has payment history, so it cannot be deleted. Deactivate it instead to hide it from new drivers.');
        }

        // Archive on Stripe
        $this->archiveStripeProduct($plan);

        $plan->delete();

        return redirect()->route('admin.plans.index')->with('success', 'Plan deleted successfully.');
    }

    private function uniqueSlug(string $name): string
    {
        $base = Str::slug($name) ?: 'plan';
        $slug = $base;

        for ($i = 2; Plan::where('slug', $slug)->exists(); $i++) {
            $slug = "{$base}-{$i}";
        }

        return $slug;
    }

    private function validatePlan(Request $request): array
    {
        return $request->validate([
            'name' => 'required|string|max:255',
            'tagline' => 'required|string|max:500',
            'price' => 'required|numeric|min:0',
            'duration_months' => 'required|integer|min:1',
            'commission_rate' => 'required|numeric|min:0|max:100',
            'renewal_price' => 'required|numeric|min:0',
            'is_popular' => 'boolean',
            'is_active' => 'boolean',
        ]);
    }

    private function syncPlanToStripe(Plan $plan): ?string
    {
        if (!config('stripe.secret')) {
            return null;
        }

        try {
            \Stripe\Stripe::setApiKey(config('stripe.secret'));

            // Create or update Stripe Product
            if ($plan->stripe_product_id) {
                \Stripe\Product::update($plan->stripe_product_id, [
                    'name' => $plan->name,
                    'description' => $plan->tagline,
                    'active' => $plan->is_active,
                ]);
            } else {
                $product = \Stripe\Product::create([
                    'name' => $plan->name,
                    'description' => $plan->tagline,
                ]);
                $plan->stripe_product_id = $product->id;
            }

            // Create new Stripe Price (prices are immutable in Stripe)
            $price = \Stripe\Price::create([
                'product' => $plan->stripe_product_id,
                'unit_amount' => $plan->priceInPence(),
                'currency' => 'gbp',
            ]);

            // Deactivate old price if exists
            if ($plan->stripe_price_id && $plan->stripe_price_id !== $price->id) {
                try {
                    \Stripe\Price::update($plan->stripe_price_id, ['active' => false]);
                } catch (\Exception $e) {
                    // Old price may not exist, ignore
                }
            }

            $plan->stripe_price_id = $price->id;
            $plan->save();

            return null;
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }

    private function archiveStripeProduct(Plan $plan): void
    {
        if (!config('stripe.secret') || !$plan->stripe_product_id) {
            return;
        }

        try {
            \Stripe\Stripe::setApiKey(config('stripe.secret'));
            \Stripe\Product::update($plan->stripe_product_id, ['active' => false]);
        } catch (\Exception $e) {
            // Ignore Stripe errors during delete
        }
    }
}
