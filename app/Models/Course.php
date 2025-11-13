<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    /** @use HasFactory<\Database\Factories\CourseFactory> */
    use HasFactory;

    protected $fillable = ['course_code', 'course_name', 'course_credits'];

    public function students() {
        return $this->belongsToMany(Student::class, 'student_course');
    }
}
