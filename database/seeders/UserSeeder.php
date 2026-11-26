<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Admin
        User::updateOrCreate(
            ['email' => 'admin@niceparkrumpin.com'],
            [
                'name' => 'Admin The Nice Park',
                'phone' => '081234567890',
                'password' => Hash::make('password'),
                'role' => UserRole::Admin,
                'is_active' => true,
            ]
        );

        // Staff
        User::updateOrCreate(
            ['email' => 'staff@niceparkrumpin.com'],
            [
                'name' => 'Staf Operasional',
                'phone' => '081234567891',
                'password' => Hash::make('password'),
                'role' => UserRole::Staff,
                'is_active' => true,
            ]
        );

        // Customer
        User::updateOrCreate(
            ['email' => 'customer@gmail.com'],
            [
                'name' => 'Budi Santoso',
                'phone' => '081234567892',
                'password' => Hash::make('password'),
                'role' => UserRole::Customer,
                'is_active' => true,
            ]
        );
    }
}
