<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Student;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $allCourses = Course::all()->pluck('id');

        Student::factory()->count(50)->create()->each(function($student) use ($allCourses) {
            $student->courses()->attach(
                $allCourses->random(rand(1,2))
            );
        });
    }
}
