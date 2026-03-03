<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
        'manage products',
        'manage categories',
        'manage orders',
        'manage customers',
        'view reports'
    ];

    foreach ($permissions as $permission) {
        Permission::create(['name' => $permission]);
    }

    $admin = Role::create(['name' => 'Super Admin']);
    $admin->givePermissionTo($permissions);

    Role::create(['name' => 'Manager']);
    Role::create(['name' => 'Staff']);
    }
}
