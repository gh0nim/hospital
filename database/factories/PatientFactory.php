<?php

namespace Database\Factories;

use App\Models\Doctor;
use App\Models\Section;
use App\Models\Patient;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Patient>
 */
class PatientFactory extends Factory
{

    public function definition()
    {

        return [
            'name' => $this->faker->name,
            'phone' => $this->faker->phoneNumber,
            'discription' => $this->faker->text(30),
            'Date_of_Birth' => $this->faker->date(),
            'Gender' => $this->faker->randomElement([1, 2]),
            // 'doctor_id' => $doctor_id = Doctor::all()->random()->id,

            'doctor_id' => $doctor_id = Doctor::inRandomOrder()->first()->id,
            'section_id' => $section_id = Doctor::find($doctor_id)->section_id,



            // 'section_id' => Patient::where('doctor_id', $doctor_id)->first(),
        ];
    }
}
