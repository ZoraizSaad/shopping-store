<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::query()
            ->where('role', User::ROLE_ADMIN)
            ->where('email', '!=', User::ADMIN_EMAIL)
            ->update(['role' => User::ROLE_USER]);

        User::updateOrCreate(
            ['email' => User::ADMIN_EMAIL],
            [
                'name' => User::ADMIN_NAME,
                'password' => User::ADMIN_PASSWORD,
                'role' => User::ROLE_ADMIN,
                'email_verified_at' => now(),
            ],
        );
    }
}
