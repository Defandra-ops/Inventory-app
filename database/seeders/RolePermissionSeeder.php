<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\Permission;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create permissions
        $permissions = [
            ['name' => 'view_products', 'display_name' => 'View Products'],
            ['name' => 'edit_products', 'display_name' => 'Edit Products'],
            ['name' => 'delete_products', 'display_name' => 'Delete Products'],
            ['name' => 'view_users', 'display_name' => 'View Users'],
            ['name' => 'edit_users', 'display_name' => 'Edit Users'],
            ['name' => 'delete_users', 'display_name' => 'Delete Users'],
            ['name' => 'view_accounts', 'display_name' => 'View Accounts'],
            ['name' => 'edit_accounts', 'display_name' => 'Edit Accounts'],
            ['name' => 'view_reports', 'display_name' => 'View Reports'],
            ['name' => 'export_reports', 'display_name' => 'Export Reports'],
        ];

        foreach ($permissions as $permission) {
            Permission::updateOrCreate(
                ['name' => $permission['name']],
                ['display_name' => $permission['display_name']]
            );
        }

        // Create roles and assign permissions
        $adminRole = Role::updateOrCreate(
            ['name' => 'admin'],
            [
                'display_name' => 'Admin',
                'description' => 'Full system access'
            ]
        );
        $adminRole->permissions()->sync(Permission::pluck('id'));

        $managerRole = Role::updateOrCreate(
            ['name' => 'manager'],
            [
                'display_name' => 'Manager',
                'description' => 'Can manage products, accounts and view reports'
            ]
        );
        $managerPermissions = Permission::whereIn('name', [
            'view_products',
            'edit_products',
            'view_users',
            'view_accounts',
            'edit_accounts',
            'view_reports',
            'export_reports',
        ])->pluck('id');
        $managerRole->permissions()->sync($managerPermissions);

        $userRole = Role::updateOrCreate(
            ['name' => 'user'],
            [
                'display_name' => 'User',
                'description' => 'Can view products and accounts'
            ]
        );
        $userPermissions = Permission::whereIn('name', [
            'view_products',
            'view_accounts',
        ])->pluck('id');
        $userRole->permissions()->sync($userPermissions);
    }
}
