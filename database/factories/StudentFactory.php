<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Student>
 */
class StudentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'class' => 'Grade ' . rand(7, 9),
            'phone_number' => fake()->phoneNumber,
            'created_at'   => now(),
            'updated_at'   => now(),
        ];
    }
}
