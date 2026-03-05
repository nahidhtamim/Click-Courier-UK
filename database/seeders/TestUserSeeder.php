<?php

namespace Database\Seeders;

use App\Models\Plan;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class TestUserSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::updateOrCreate(
            ['email' => 'driver@clickcourier.co.uk'],
            [
                'name' => 'John Smith',
                'first_name' => 'John',
                'last_name' => 'Smith',
                'password' => Hash::make('password123'),
                'phone' => '+44 7700 900000',
                'is_admin' => false,
                'status' => 'pending',
                'auto_renew' => true,
                'driving_licence_front' => 'drivers/test/licence_front.pdf',
                'driving_licence_back' => 'drivers/test/licence_back.pdf',
                'insurance_document' => 'drivers/test/insurance.pdf',
            ]
        );

        $plan = Plan::where('slug', 'standard')->first();

        if ($plan && $user->subscriptions()->count() === 0) {
            Subscription::create([
                'user_id' => $user->id,
                'plan_id' => $plan->id,
                'stripe_checkout_session_id' => 'cs_test_demo_session',
                'status' => 'active',
                'amount_paid' => $plan->price,
                'starts_at' => now(),
                'ends_at' => now()->addMonths($plan->duration_months),
                'auto_renew' => true,
            ]);
        }
    }
}
