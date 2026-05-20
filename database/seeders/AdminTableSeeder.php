<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $superAdmin = Admin::create([
            'name' => 'super',
            'email' => 'super@super',
            'password' => Hash::make('123456789'),
            'phone'=>fake()->phoneNumber()
        ]);
        $superAdmin->assignRole('Super Admin');

        // Creating Admin User
        $admin = Admin::create([
            'name' => 'admin',
            'email' => 'admin@admin',
            'password' => Hash::make('123456789'),
            'phone'=>fake()->phoneNumber()

        ]);
        $admin->assignRole('Admin');

        // Creating Product Manager User
        $productManager = Admin::create([
            'name' => 'manager',
            'email' => 'manager@manager',
            'password' => Hash::make('123456789'),
            'phone'=>fake()->phoneNumber()

        ]);
        $productManager->assignRole('Product Manager');
    }
}
