<?php

namespace App\Models;

use App\Mail\SubscriptionPurchased;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;

class Subscription extends Model
{
    protected $fillable = [
        'user_id',
        'plan_id',
        'stripe_checkout_session_id',
        'stripe_subscription_id',
        'stripe_payment_intent_id',
        'status',
        'amount_paid',
        'starts_at',
        'ends_at',
        'auto_renew',
        'plan_name_snapshot',
        'plan_price_snapshot',
        'plan_commission_snapshot',
        'plan_duration_snapshot',
    ];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'amount_paid' => 'decimal:2',
            'plan_price_snapshot' => 'decimal:2',
            'plan_commission_snapshot' => 'decimal:2',
            'auto_renew' => 'boolean',
        ];
    }

    /** Active and not past its end date. */
    public function scopeCurrent(Builder $query): void
    {
        $query->where('status', 'active')
            ->where(fn (Builder $q) => $q->whereNull('ends_at')->orWhere('ends_at', '>', now()));
    }

    /** Start a subscription, keeping a copy of the plan details at time of purchase. */
    public static function startFor(User $user, Plan $plan, ?string $checkoutSessionId = null): self
    {
        return static::create([
            'user_id' => $user->id,
            'plan_id' => $plan->id,
            'stripe_checkout_session_id' => $checkoutSessionId,
            'status' => 'active',
            'amount_paid' => $plan->price,
            'starts_at' => now(),
            'ends_at' => now()->addMonths($plan->duration_months),
            'auto_renew' => $user->auto_renew ?? false,
            'plan_name_snapshot' => $plan->name,
            'plan_price_snapshot' => $plan->price,
            'plan_commission_snapshot' => $plan->commission_rate,
            'plan_duration_snapshot' => $plan->duration_months,
        ]);
    }

    /**
     * Turn a paid Stripe Checkout session into a subscription, exactly once.
     * The buyer and plan come from Stripe's own record of the session, never
     * from the browser. Called by both the return page and the webhook.
     */
    public static function fulfilCheckout(object $session): ?self
    {
        if ($session->payment_status !== 'paid') {
            return null;
        }

        $user = User::find($session->metadata->user_id ?? null);
        $plan = Plan::find($session->metadata->plan_id ?? null);

        if (!$user || !$plan) {
            return null;
        }

        return Cache::lock("checkout:{$session->id}", 10)->block(5, function () use ($session, $user, $plan) {
            if ($existing = static::where('stripe_checkout_session_id', $session->id)->first()) {
                return $existing;
            }

            $subscription = static::startFor($user, $plan, $session->id);
            $subscription->sendConfirmation();

            return $subscription;
        });
    }

    public function sendConfirmation(): void
    {
        try {
            Mail::to($this->user->email)->send(new SubscriptionPurchased($this->user, $this->plan, $this));
        } catch (\Exception $e) {
            // Don't block purchase if email fails
        }
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(Plan::class);
    }

    public function isActive(): bool
    {
        return $this->status === 'active' && ($this->ends_at === null || $this->ends_at->isFuture());
    }

    public function getPlanNameAttribute(): string
    {
        return $this->plan_name_snapshot ?? $this->plan?->name ?? 'Unknown Plan';
    }
}
