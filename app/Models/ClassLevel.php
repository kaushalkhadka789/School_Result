<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ClassLevel extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'numeric_value',
        'section',
        'is_active',
        'class_teacher_id',
        'description'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'numeric_value' => 'integer'
    ];

    /**
     * Get the students in this class.
     */
    public function students()
    {
        return $this->hasMany(User::class, 'class_level_id')
            ->whereHas('roles', function($q) {
                $q->where('name', 'student');
            });
    }

    /**
     * Get the class teacher for this class.
     */
    public function classTeacher()
    {
        return $this->belongsTo(User::class, 'class_teacher_id')
            ->whereHas('roles', function($q) {
                $q->where('name', 'teacher');
            });
    }

    /**
     * Get the subjects for this class.
     */
    public function subjects()
    {
        return $this->belongsToMany(Subject::class, 'class_subject', 'class_level_id', 'subject_id')
            ->withTimestamps();
    }
}
