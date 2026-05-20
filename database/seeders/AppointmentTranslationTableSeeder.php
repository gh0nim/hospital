<?php

namespace Database\Seeders;

use App\Models\AppointmentTranslation;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AppointmentTranslationTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        AppointmentTranslation::factory()->count(5)->create();

    }
}
