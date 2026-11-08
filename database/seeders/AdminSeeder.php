<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $name = env('POS2_ADMIN_NAME', 'POS2 Administrator');
        $email = env('POS2_ADMIN_EMAIL', 'admin@gmail.com');
        $password = env('POS2_ADMIN_PASSWORD', 'password');

        User::query()->firstOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'password' => Hash::make($password),
                'email_verified_at' => now(),
            ]
        );

        $this->command->info('POS2 administrator account is ready.');
    }
}
