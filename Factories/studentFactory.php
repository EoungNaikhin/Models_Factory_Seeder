<?php

namespace Database\Factories;

use App\Models\student;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<student>
 */
class studentFactory extends Factory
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
            'age' => fake()->numberBetween(18, 30),
            'major'=> fake()->randomElement([
                'Computer Science',
                'Management',
                'Digital Marketing',
                'International Relationship',
                'Banking and Finance',
                'English Literacy',
                'Engineering',
                'Theology',
                'Human resource'
            ]),
        ];
    }
}
