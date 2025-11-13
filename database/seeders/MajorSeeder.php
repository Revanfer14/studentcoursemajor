<?php

namespace Database\Seeders;

use App\Models\Major;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MajorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Manual bikin 3
        $majors = [[
            'major_code' => 'CS',
            'major_name' => 'Computer Science',
            'major_faculty' => 'School of Computer Science'
        ],[
            'major_code' => 'IS',
            'major_name' => 'Information System',
            'major_faculty' => 'School of Information System'
        ]];

        Major::create([
            'major_code' => 'MC',
            'major_name' => 'Mass Communication',
            'major_faculty' => 'Faculty of Communication'
        ]);

        foreach($majors as $maj) {
            Major::create($maj);
        }

        // -----------------------------
        // Bikin dummy data
        // Factory -> Dummy data
        // Major::factory()->count(3)->create();
    }
}
