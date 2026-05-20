<?php

namespace Database\Factories;

use App\Models\Appointment;
use App\Models\Doctor;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 */
class AppointmentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $ids = Doctor::all('id');
        return [

            'doctor_id' => $this->faker->unique()->randomElement($ids),
            'created_at' => now(),
            'updated_at' => now(),

        ];
    }
}
