<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Major extends Model
{
    /** @use HasFactory<\Database\Factories\MajorFactory> */
    use HasFactory;

    protected $fillable = ['major_code', 'major_name', 'major_faculty'];

    public function students() {
        return $this->hasMany(Student::class);
    }
}
