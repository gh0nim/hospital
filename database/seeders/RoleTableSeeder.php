<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class RoleTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $super_admin = Role::create(['name' => 'Super Admin', 'guard_name' => 'admin']);

        $admin = Role::create(['name' => 'Admin', 'guard_name' => 'admin']);

        $productManager = Role::create(['name' => 'Product Manager', 'guard_name' => 'admin']);

        $user = Role::create(['name' => 'User']);

        $super_admin->givePermissionTo([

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

        ]);
        $admin->givePermissionTo([

            'view-patient',
            'create-patient',
            'edit-patient',
            'delete-patient',

            'view-section',
            'create-section',
            'edit-section',
            'delete-section',
        ]);

        $productManager->givePermissionTo([

            'view-patient',
            'create-patient',
            'edit-patient',
            'delete-patient',

            'view-section',
            'create-section',
            'edit-section',
            'delete-section',
        ]);

        $user->givePermissionTo([

         
            'view-role',        
            'view-admin',
            'view-doctor',
            'view-patient',
            'view-section',
          
        ]);
    }
}
