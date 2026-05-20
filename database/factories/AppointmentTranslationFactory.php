<?php

namespace Database\Factories;

use App\Models\Appointment;
use App\Models\AppointmentTranslation;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\DB;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Appointment>
 */
class AppointmentTranslationFactory extends Factory
{

    public function definition(): array
    {
        $ids = Appointment::all('id');

        return [
            'name' => $this->faker->randomElement([
                'Mon',
                'Tue',
                'Wed',
                'Thu',
                'Fri',
                'Sat',
                'Sun'
            ]),
            'locale' => 'en',
            'appointment_id' => $this->faker->unique()->randomElement($ids)
            //to create ids based on appointments ids
        ];
    }
}
