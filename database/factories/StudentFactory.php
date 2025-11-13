<?php

namespace Database\Factories;

use App\Models\Major;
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
            //
            'students_nim' => fake()->unique()->numerify('27###'),
            'students_name' => fake()->name(),
            'students_gpa' => fake()->randomFloat(2, '2.00', '4.00'),

            'major_id' => Major::inRandomOrder()->first()->id,
        ];
    }
}
