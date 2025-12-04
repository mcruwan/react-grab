<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * 
     * Default User Passwords:
     * - Super Admin: SuperAdmin@2024!Secure
     * - Admin: Admin@2024!Secure
     * - Manager: Manager@2024!Secure
     */
    public function run(): void
    {
        // Super Admin User
        User::create([
            'name' => 'Super Admin',
            'email' => 'superadmin@ss-data.com',
            'password' => Hash::make('SuperAdmin@2024!Secure'),
            'role' => 'super_admin',
        ]);

        // Admin User
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@ss-data.com',
            'password' => Hash::make('Admin@2024!Secure'),
            'role' => 'admin',
        ]);

        // Manager User
        User::create([
            'name' => 'Manager User',
            'email' => 'manager@ss-data.com',
            'password' => Hash::make('Manager@2024!Secure'),
            'role' => 'manager',
        ]);
    }
}







