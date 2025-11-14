<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mark extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'exam_id',
        'marks_obtained',
        'total_marks',
        'grade',
        'percentage',
        'remarks',
        'is_absent',
    ];

    protected function casts(): array
    {
        return [
            'marks_obtained' => 'decimal:2',
            'total_marks' => 'decimal:2',
            'percentage' => 'decimal:2',
            'is_absent' => 'boolean',
        ];
    }

    // Relationships
    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function exam()
    {
        return $this->belongsTo(Exam::class);
    }

    // Helper methods
    public function calculateGrade(): string
    {
        if ($this->is_absent) {
            return 'AB';
        }

        $percentage = $this->percentage;

        if ($percentage >= 90) return 'A+';
        if ($percentage >= 80) return 'A';
        if ($percentage >= 70) return 'B+';
        if ($percentage >= 60) return 'B';
        if ($percentage >= 50) return 'C+';
        if ($percentage >= 40) return 'C';
        return 'F';
    }

    public function calculatePercentage(): float
    {
        if ($this->total_marks == 0) return 0;
        return ($this->marks_obtained / $this->total_marks) * 100;
    }
}
