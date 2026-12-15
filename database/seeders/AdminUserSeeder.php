<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = (string) env('ADMIN_SEED_EMAIL', '');
        $name = (string) env('ADMIN_SEED_NAME', '');
        $phone = (string) env('ADMIN_SEED_PHONE', '');
        $password = (string) env('ADMIN_SEED_PASSWORD', '');

        if ($email === '' || $name === '' || $password === '') {
            throw new RuntimeException('Variabel ADMIN_SEED_NAME, ADMIN_SEED_EMAIL, dan ADMIN_SEED_PASSWORD wajib diisi di .env.');
        }

        User::query()->updateOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'phone' => $phone !== '' ? $phone : null,
                'role' => 'admin',
                'is_active' => true,
                'email_verified_at' => now(),
                'password' => $password,
            ],
        );
    }
}
