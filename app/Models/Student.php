<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'student_id',
        'class_id',
        'roll_number',
        'admission_date',
        'guardian_name',
        'guardian_phone',
        'guardian_email',
        'blood_group',
        'medical_conditions',
    ];

    protected function casts(): array
    {
        return [
            'admission_date' => 'date',
        ];
    }

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function schoolClass()
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    public function marks()
    {
        return $this->hasMany(Mark::class);
    }

    public function exams()
    {
        return $this->belongsToMany(Exam::class, 'marks')->withPivot('marks_obtained', 'grade', 'remarks');
    }
}
