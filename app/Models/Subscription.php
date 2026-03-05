<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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
