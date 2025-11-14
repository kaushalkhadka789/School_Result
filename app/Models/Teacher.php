<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'employee_id',
        'department',
        'qualification',
        'experience_years',
        'salary',
        'joining_date',
    ];

    protected function casts(): array
    {
        return [
            'joining_date' => 'date',
            'salary' => 'decimal:2',
        ];
    }

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function courses()
    {
        return $this->belongsToMany(Course::class, 'teacher_courses');
    }

    public function classes()
    {
        return $this->belongsToMany(SchoolClass::class, 'teacher_classes');
    }

    public function exams()
    {
        return $this->hasMany(Exam::class);
    }
}
