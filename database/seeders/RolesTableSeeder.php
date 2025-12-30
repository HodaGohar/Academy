<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesTableSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            'student',
            'teacher',
            'admin',
            'institution admin',
        ];

        foreach ($roles as $role) {
            Role::firstOrCreate(['name' => $role, 'guard_name' => 'web']);
        }

        // Create permissions from config
        $permissions = [
            'create curricula', 'view curricula', 'update curricula', 'delete curricula',
            'create stages', 'view stages', 'update stages', 'delete stages',
            'create grades', 'view grades', 'update grades', 'delete grades',
            'create terms', 'view terms', 'update terms', 'delete terms',
            'create subjects', 'view subjects', 'update subjects', 'delete subjects',
            'create courses','update courses','delete courses','create lessons','update lessons',
            'delete lessons'
        ];
        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        // Assign all permissions to admin
        $adminRole = Role::where('name', 'admin')->first();
        if ($adminRole) {
            $adminRole->syncPermissions(Permission::all());
        }
    }
}
