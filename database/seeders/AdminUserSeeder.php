<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::firstOrCreate(
            ['email' => 'admin@busticket.com'],
            [
                'name'     => 'Administrator',
                'phone'    => '081234567890',
                'password' => Hash::make('password'),
                'role'     => 'admin',
            ]
        );

        // Demo user
        User::firstOrCreate(
            ['email' => 'user@busticket.com'],
            [
                'name'     => 'Budi Santoso',
                'phone'    => '082345678901',
                'password' => Hash::make('password'),
                'role'     => 'user',
            ]
        );
    }
}
