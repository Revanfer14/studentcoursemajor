<?php

namespace Database\Seeders;

use App\Models\Course;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Manual
        Course::create([
            'course_code' => 'CS123',
            'course_name' => 'Algorithm and Programming',
            'course_credits' => 6
        ]);

        Course::create([
            'course_code' => 'CS231',
            'course_name' => 'Compilation Technique',
            'course_credits' => 4
        ]);

        // Factory
        Course::factory()->count(6)->create();
    }
}
