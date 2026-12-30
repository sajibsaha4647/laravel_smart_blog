<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $registrar = app(PermissionRegistrar::class);
        $registrar->forgetCachedPermissions();

        $permissions = [
            'manage posts',
            'edit any post',
            'manage categories',
            'manage comments',
            'manage users',
            'manage roles',
            'manage settings',
        ];

        foreach ($permissions as $permission) {
            Permission::findOrCreate($permission);
        }

        $registrar->forgetCachedPermissions();

        Role::findOrCreate('Super Admin')->syncPermissions($permissions);
        Role::findOrCreate('Editor')->syncPermissions(['manage posts', 'edit any post', 'manage categories', 'manage comments']);
        Role::findOrCreate('Author')->syncPermissions(['manage posts']);
    }
}
