<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            'view categories',
            'create categories',
            'edit categories',
            'delete categories',

            'view locations',
            'create locations',
            'edit locations',
            'delete locations',

            'view inventories',
            'create inventories',
            'edit inventories',
            'delete inventories',

            'view loans',
            'create loans',
            'approve loans',
            'reject loans',
            'return loans',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web',
            ]);
        }

        $admin = Role::firstOrCreate([
            'name' => 'admin',
            'guard_name' => 'web',
        ]);

        $mahasiswa = Role::firstOrCreate([
            'name' => 'mahasiswa',
            'guard_name' => 'web',
        ]);

        $dosen = Role::firstOrCreate([
            'name' => 'dosen',
            'guard_name' => 'web',
        ]);

        $admin->syncPermissions($permissions);

        $mahasiswa->syncPermissions([
            'view inventories',
            'view loans',
            'create loans',
        ]);

        $dosen->syncPermissions([
            'view inventories',
            'view loans',
            'create loans',
        ]);

        app()[PermissionRegistrar::class]->forgetCachedPermissions();
    }
}