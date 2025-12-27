<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create admin user
        $admin = User::firstOrCreate([
            'email' => 'admin@example.com'
        ], [
            'name' => 'Admin User',
            'password' => Hash::make('password')
        ]);

        // Create manager user
        $manager = User::firstOrCreate([
            'email' => 'manager@example.com'
        ], [
            'name' => 'Manager User',
            'password' => Hash::make('password')
        ]);

        // Create staff users
        $staff1 = User::firstOrCreate([
            'email' => 'staff1@example.com'
        ], [
            'name' => 'Staff User 1',
            'password' => Hash::make('password')
        ]);

        $staff2 = User::firstOrCreate([
            'email' => 'staff2@example.com'
        ], [
            'name' => 'Staff User 2',
            'password' => Hash::make('password')
        ]);

        // Assign roles to users
        $adminRole = Role::where('name', 'admin')->first();
        $managerRole = Role::where('name', 'manager')->first();
        $staffRole = Role::where('name', 'staff')->first();

        $admin->roles()->attach($adminRole);
        $manager->roles()->attach($managerRole);
        $staff1->roles()->attach($staffRole);
        $staff2->roles()->attach($staffRole);
    }
}
