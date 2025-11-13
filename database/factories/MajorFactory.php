<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Major>
 */
class MajorFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'major_code' => strtoupper(fake()->unique()->lexify('??')),
            'major_name' => fake()->words(2, true) . ' Program',
            'major_faculty' => 'Faculty of ' . fake()->word(), 
        ];
    }
}
