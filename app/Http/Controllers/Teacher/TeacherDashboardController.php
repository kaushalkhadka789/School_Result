<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Teacher;
use App\Models\Course;
use App\Models\SchoolClass;
use App\Models\Exam;
use App\Models\Mark;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TeacherDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $teacher = Teacher::where('user_id', $user->id)->with(['courses', 'classes', 'exams'])->first();
        
        if (!$teacher) {
            return redirect()->route('home')->with('error', 'Teacher profile not found. Please contact administrator.');
        }

        $stats = [
            'courses' => $teacher->courses->count(),
            'classes' => $teacher->classes->count(),
            'exams' => $teacher->exams->count(),
            'students' => Student::whereIn('class_id', $teacher->classes->pluck('id'))->count(),
        ];

        $recentExams = $teacher->exams()->latest()->take(5)->get();
        $upcomingExams = $teacher->exams()->where('exam_date', '>', now())->orderBy('exam_date')->take(5)->get();

        return view('teacher.dashboard', compact('teacher', 'stats', 'recentExams', 'upcomingExams'));
    }

    public function courses()
    {
        $user = Auth::user();
        $teacher = Teacher::where('user_id', $user->id)->with('courses')->first();
        
        return view('teacher.courses', compact('teacher'));
    }

    public function classes()
    {
        $user = Auth::user();
        $teacher = Teacher::where('user_id', $user->id)->with(['classes.students.user', 'classes.course'])->first();
        
        return view('teacher.classes', compact('teacher'));
    }

    public function exams()
    {
        $user = Auth::user();
        $teacher = Teacher::where('user_id', $user->id)->first();
        $exams = Exam::where('teacher_id', $teacher->id)->with(['course', 'schoolClass'])->latest()->paginate(10);
        
        return view('teacher.exams', compact('teacher', 'exams'));
    }
}
