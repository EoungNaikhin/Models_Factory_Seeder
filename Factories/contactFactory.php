<?php

namespace Database\Factories;

use App\Models\contact;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Model>
 */
class contactFactory extends Factory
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
            'email' => fake()->unique()->safeEmail(),
            'name' => fake()->name(),
            'topic'=> fake()->randomElement([
                'A',
                'B',
                'C',
                'D'


            ]),
            'message' => fake()->paragraph(),
        ];

        }
}