<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // Try to update existing admin or create new one
        User::updateOrCreate(
            ['email' => 'admin@tutionlink.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'email_verified' => true,
                'is_active' => true,
            ]
        );

        // Also create a backup admin account
        User::updateOrCreate(
            ['email' => 'superadmin@tutionlink.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('superadmin123'),
                'role' => 'admin',
                'email_verified' => true,
                'is_active' => true,
            ]
        );

        echo "Admin accounts created/updated successfully!\n";
        echo "Email: admin@tutionlink.com, Password: admin123\n";
        echo "Email: superadmin@tutionlink.com, Password: superadmin123\n";
    }
}
