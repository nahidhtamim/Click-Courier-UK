<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Plan extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'tagline',
        'price',
        'duration_months',
        'commission_rate',
        'renewal_price',
        'stripe_price_id',
        'stripe_product_id',
        'features',
        'is_popular',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'features' => 'array',
            'price' => 'decimal:2',
            'renewal_price' => 'decimal:2',
            'commission_rate' => 'decimal:2',
            'is_popular' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    /** Price in pence. Rounded, because 79.99 * 100 is 7998.99... as a float. */
    public function priceInPence(): int
    {
        return (int) round($this->price * 100);
    }

    /** Line item for a Stripe Checkout session. */
    public function stripeLineItem(): array
    {
        if ($this->stripe_price_id) {
            return ['price' => $this->stripe_price_id, 'quantity' => 1];
        }

        return [
            'price_data' => [
                'currency' => 'gbp',
                'product_data' => [
                    'name' => $this->name,
                    'description' => $this->tagline,
                ],
                'unit_amount' => $this->priceInPence(),
            ],
            'quantity' => 1,
        ];
    }

    public function pendingRegistrations(): HasMany
    {
        return $this->hasMany(PendingRegistration::class);
    }

    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }
}
