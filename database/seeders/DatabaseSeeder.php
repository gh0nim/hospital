<?php

namespace Database\Seeders;


use Illuminate\Database\Seeder;


class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            SectionTableSeeder::class,
            DoctorTableSeeder::class,
            ImageTableSeeder::class,
            AppointmentTableSeeder::class,
            AppointmentTranslationTableSeeder::class,
            PatientTableSeeder::class,
            PermissionTableSeeder::class,
            RoleTableSeeder::class,
            AdminTableSeeder::class,
            UserTableSeeder::class
        ]);

        // Doctor::factory()->create(
        //     [
        //         'name' => 'Test User',
        //         'email' => 'test@example.com',
        //     ]
        // );


    }
}
