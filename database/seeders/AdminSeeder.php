<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Login;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        Login::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'password'          => Hash::make('admin123'),
                'role'              => 'admin',
                'status'            => 'active',
                'email_verified_at' => now(),
            ]
        );
    }
}