<?php

namespace Database\Seeders;

use App\Models\Plan;
use Illuminate\Database\Seeder;

class PlanSeeder extends Seeder
{
    public function run(): void
    {
        Plan::updateOrCreate(
            ['slug' => 'standard'],
            [
                'name' => 'Standard Plan',
                'tagline' => 'Perfect For New Drivers Joining Our Launch',
                'price' => 79.99,
                'duration_months' => 12,
                'commission_rate' => 2.00,
                'renewal_price' => 29.99,
                'stripe_price_id' => null,
                'features' => [
                    'Full access to 9,000+ jobs daily 24/7',
                    'Instant payout — 2% commission',
                    'Priority onboarding',
                    '6 months FREE',
                ],
                'is_popular' => false,
                'is_active' => true,
            ]
        );

        Plan::updateOrCreate(
            ['slug' => 'pro'],
            [
                'name' => 'Pro Plan',
                'tagline' => 'Perfect For Seasoned Veterans',
                'price' => 199.99,
                'duration_months' => 18,
                'commission_rate' => 0.00,
                'renewal_price' => 39.99,
                'stripe_price_id' => null,
                'features' => [
                    'Full access to 9,000+ jobs daily 24/7',
                    'Instant payout — 0% commission',
                    'Priority support 24/7',
                    'Self invoicing',
                    'HMRC URC file ready',
                    '6 months FREE',
                ],
                'is_popular' => true,
                'is_active' => true,
            ]
        );
    }
}
