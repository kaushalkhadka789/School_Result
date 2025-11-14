<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'description',
        'credits',
        'duration_hours',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    // Relationships
    public function teachers()
    {
        return $this->belongsToMany(Teacher::class, 'teacher_courses');
    }

    public function classes()
    {
        return $this->hasMany(SchoolClass::class);
    }

    public function exams()
    {
        return $this->hasMany(Exam::class);
    }
}
