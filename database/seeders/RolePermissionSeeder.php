<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get all roles and permissions
        $adminRole = Role::where('name', 'admin')->first();
        $managerRole = Role::where('name', 'manager')->first();
        $staffRole = Role::where('name', 'staff')->first();

        // Admin gets all permissions
        $allPermissions = Permission::all();
        $adminRole->permissions()->attach($allPermissions);

        // Manager gets specific permissions
        $managerPermissions = Permission::whereIn('name', [
            'products.create',
            'products.update',
            'products.delete',
            'categories.create',
            'categories.update',
            'categories.delete',
        ])->get();
        $managerRole->permissions()->attach($managerPermissions);

        // Staff gets limited permissions
        $staffPermissions = Permission::whereIn('name', [
            'products.create',
            'products.update',
            'categories.create',
            'categories.update',
        ])->get();
        $staffRole->permissions()->attach($staffPermissions);
    }
}
