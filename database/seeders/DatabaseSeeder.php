<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->call([
            AdminSeeder::class,
            PlanSeeder::class,
            SettingsSeeder::class,
            FaqSeeder::class,
        ]);

        // Demo driver with a known password: never on the live site
        if (!app()->environment('production')) {
            $this->call(TestUserSeeder::class);
        }
    }
}
