<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Mark;
use App\Models\Exam;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $student = Student::where('user_id', $user->id)
            ->with(['schoolClass.course', 'marks.exam.course'])
            ->first();
        
        if (!$student) {
            return redirect()->route('home')->with('error', 'Student profile not found. Please contact administrator.');
        }

        $stats = [
            'total_exams' => $student->marks->count(),
            'passed_exams' => $student->marks->where('percentage', '>=', 40)->count(),
            'average_percentage' => $student->marks->avg('percentage') ?? 0,
            'current_class' => $student->schoolClass->name . ' - ' . $student->schoolClass->section,
        ];

        $recentResults = $student->marks()
            ->with(['exam.course'])
            ->latest()
            ->take(5)
            ->get();

        $upcomingExams = Exam::where('class_id', $student->class_id)
            ->where('exam_date', '>', now())
            ->where('is_published', true)
            ->orderBy('exam_date')
            ->take(5)
            ->get();

        return view('student.dashboard', compact('student', 'stats', 'recentResults', 'upcomingExams'));
    }

    public function profile()
    {
        $user = Auth::user();
        $student = Student::where('user_id', $user->id)
            ->with(['user', 'schoolClass.course'])
            ->first();
        
        return view('student.profile', compact('student'));
    }

    public function results()
    {
        $user = Auth::user();
        $student = Student::where('user_id', $user->id)->first();
        
        $results = Mark::where('student_id', $student->id)
            ->with(['exam.course', 'exam.schoolClass'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        
        return view('student.results', compact('student', 'results'));
    }

    public function courses()
    {
        $user = Auth::user();
        $student = Student::where('user_id', $user->id)
            ->with(['schoolClass.course'])
            ->first();
        
        // Get all exams for the student's class to show course-wise results
        $courseResults = Mark::where('student_id', $student->id)
            ->with(['exam.course'])
            ->get()
            ->groupBy('exam.course.name')
            ->map(function ($marks) {
                return [
                    'course' => $marks->first()->exam->course,
                    'total_exams' => $marks->count(),
                    'average_percentage' => $marks->avg('percentage'),
                    'best_grade' => $marks->min('grade'),
                    'marks' => $marks,
                ];
            });
        
        return view('student.courses', compact('student', 'courseResults'));
    }
}
