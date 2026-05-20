<?php

namespace Database\Seeders;

use App\Models\Doctor;
use Illuminate\Database\Seeder;

class DoctorTableSeeder extends Seeder
{

    public function run(): void
    {
        Doctor::factory()->count(100)->create();

    }
}
