<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $password = config('app.seed_admin_password');

        // The fallback is public (it is in this repository), so it is for local use only
        if (!$password && !app()->environment('local', 'testing')) {
            throw new \RuntimeException('Set SEED_ADMIN_PASSWORD before seeding outside local development.');
        }

        // firstOrCreate, so re-seeding never resets a changed admin password
        User::firstOrCreate(
            ['email' => 'admin@clickcourier.co.uk'],
            [
                'name' => 'Admin',
                'first_name' => 'Admin',
                'last_name' => 'User',
                'password' => Hash::make($password ?: 'ClickCourier2026!'),
                'is_admin' => true,
                'status' => 'approved',
            ]
        );
    }
}
