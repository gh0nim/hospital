<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
    
        // Creating Application User
        $user = User::create([
            'name' => 'user',
            'email' => 'user@user',
            'password' => Hash::make('123456789'),
            'phone'=>fake()->phoneNumber()

        ]);
        $user->assignRole('User');
    }
}
