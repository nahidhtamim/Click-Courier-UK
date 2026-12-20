<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // firstOrCreate, so re-seeding never resets a changed admin password
        User::firstOrCreate(
            ['email' => 'admin@clickcourier.co.uk'],
            [
                'name' => 'Admin',
                'first_name' => 'Admin',
                'last_name' => 'User',
                'password' => Hash::make('ClickCourier2026!'),
                'is_admin' => true,
                'status' => 'approved',
            ]
        );
    }
}
