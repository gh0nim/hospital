<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class PermissionTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            'create-role',
            'edit-role',
            'delete-role',
            'view-role',

            'create-admin',
            'edit-admin',
            'delete-admin',
            'view-admin',

            'view-doctor',
            'create-doctor',
            'edit-doctor',
            'delete-doctor',

            'view-patient',
            'create-patient',
            'edit-patient',
            'delete-patient',

            'view-section',
            'create-section',
            'edit-section',
            'delete-section',
        ];

        $guards = ['admin', 'web'];

        // Looping and Inserting Array's Permissions into Permission Table
        foreach ($permissions as $permission) {
            foreach ($guards as $guard) {
                Permission::create(['name' => $permission, 'guard_name' => $guard]);
            }
        }
    }
}
