<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    /** @use HasFactory<\Database\Factories\StudentFactory> */
    use HasFactory;

    protected $fillable = ['students_nim', 'students_name', 'students_gpa', 'major_id'];

    // Many to Many
    public function courses() {
        return $this->belongsToMany(Course::class, 'student_course');
    }

    // Many to One (belongsTo)
    public function major() {
        return $this->belongsTo(Major::class);
    }
}
