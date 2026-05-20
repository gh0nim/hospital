<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;


class AdminFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            [
                // 'name' => ['super', 'admin', 'manager'],
                // 'email' => ['super@super', 'admin@admin', 'manager@manager'],
                // 'password' => ['123456789', '123456789', '123456789']
            ]
        ];
    }
}
