<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleAndPermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // create permissions
        $permissions = [
            // roles,
            'role-list',
            'role-create',
            'role-show',
            'role-update',
            'role-delete',
            // permissions,
            'permission-list',
            'permission-create',
            'permission-show',
            'permission-update',
            'permission-delete',
            // users
            'user-list',
            'user-create',
            'user-show',
            'user-update',
            'user-delete',
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // create roles and assign created permissions

        $superAdmin = Role::create(['name' => 'super-admin']);
        $superAdmin->syncPermissions(Permission::all());

        $admin = Role::create(['name' => 'admin']);
        $admin->syncPermissions([
            'role-list',
            'role-create',
            'role-show',
            'role-update',
            'role-delete',
            'permission-list',
            'permission-create',
            'permission-show',
            'permission-update',
            'permission-delete',
            'user-list',
            'user-create',
            'user-show',
            'user-update',
            'user-delete',
        ]);

        $user = Role::create(['name' => 'user']);
        $user->syncPermissions([
            'user-list',
            'user-create',
            'user-show',
            'user-update',
            'user-delete',
        ]);
    }
}
