<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DemoUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'demo@shop.test'],
            [
                'name' => 'Demo Customer',
                'password' => 'password',
                'role' => User::ROLE_USER,
                'phone' => '+977 9800000000',
                'address' => '12 Market Street, Lalitpur',
                'email_verified_at' => now(),
            ],
        );
    }
}
