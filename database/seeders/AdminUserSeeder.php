<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $name = (string) config('scholarhub.admin.name');
        $email = (string) config('scholarhub.admin.email');
        $password = (string) config('scholarhub.admin.password');

        if (app()->isProduction() && ($password === '' || $password === 'ChangeMe123!')) {
            throw new RuntimeException('Set a strong ADMIN_PASSWORD in .env before seeding in production.');
        }

        User::query()->updateOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'password' => Hash::make($password),
                'is_admin' => true,
                'email_verified_at' => now(),
            ]
        );
    }
}
