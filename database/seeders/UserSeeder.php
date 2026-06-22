<?php

namespace Database\Seeders;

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
        User::updateOrCreate(
            ['email' => 'admin@highguy.test'],
            [
                'name' => 'System Administrator',
                'full_name' => 'System Administrator',
                'role' => 'admin',
                'status' => 'active',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'procurement@mis.test'],
            [
                'name' => 'Procurement Officer',
                'full_name' => 'Procurement Officer',
                'role' => 'procurement',
                'status' => 'active',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'pharmacy@mis.test'],
            [
                'name' => 'Pharmacist',
                'full_name' => 'Pharmacist',
                'role' => 'pharmacist',
                'status' => 'active',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );
    }
}
