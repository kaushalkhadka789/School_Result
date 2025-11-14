<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Teacher;
use App\Models\Exam;
use App\Models\Mark;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class MarkController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $teacher = Teacher::where('user_id', $user->id)->first();
        $exams = Exam::where('teacher_id', $teacher->id)->with(['course', 'schoolClass'])->latest()->get();
        
        return view('teacher.marks.index', compact('teacher', 'exams'));
    }

    public function show(Exam $exam)
    {
        $user = Auth::user();
        $teacher = Teacher::where('user_id', $user->id)->first();
        
        if ($exam->teacher_id !== $teacher->id) {
            abort(403, 'Unauthorized access to this exam.');
        }

        $students = Student::where('class_id', $exam->class_id)
            ->with(['user', 'marks' => function($query) use ($exam) {
                $query->where('exam_id', $exam->id);
            }])
            ->get();

        return view('teacher.marks.show', compact('exam', 'students', 'teacher'));
    }

    public function store(Request $request, Exam $exam)
    {
        $user = Auth::user();
        $teacher = Teacher::where('user_id', $user->id)->first();
        
        if ($exam->teacher_id !== $teacher->id) {
            abort(403, 'Unauthorized access to this exam.');
        }

        $request->validate([
            'marks' => 'required|array',
            'marks.*.student_id' => 'required|exists:students,id',
            'marks.*.marks_obtained' => 'required|numeric|min:0|max:' . $exam->total_marks,
            'marks.*.is_absent' => 'boolean',
            'marks.*.remarks' => 'nullable|string|max:500',
        ]);

        DB::transaction(function () use ($request, $exam) {
            foreach ($request->marks as $markData) {
                $marksObtained = $markData['is_absent'] ?? false ? 0 : $markData['marks_obtained'];
                $percentage = $exam->total_marks > 0 ? ($marksObtained / $exam->total_marks) * 100 : 0;
                $grade = $this->calculateGrade($percentage, $markData['is_absent'] ?? false);

                Mark::updateOrCreate(
                    [
                        'student_id' => $markData['student_id'],
                        'exam_id' => $exam->id,
                    ],
                    [
                        'marks_obtained' => $marksObtained,
                        'total_marks' => $exam->total_marks,
                        'percentage' => round($percentage, 2),
                        'grade' => $grade,
                        'is_absent' => $markData['is_absent'] ?? false,
                        'remarks' => $markData['remarks'] ?? null,
                    ]
                );
            }
        });

        return redirect()->route('teacher.marks.show', $exam)
            ->with('success', 'Marks have been saved successfully.');
    }

    public function exportPdf(Exam $exam)
    {
        $user = Auth::user();
        $teacher = Teacher::where('user_id', $user->id)->first();
        
        if ($exam->teacher_id !== $teacher->id) {
            abort(403, 'Unauthorized access to this exam.');
        }

        $students = Student::where('class_id', $exam->class_id)
            ->with(['user', 'marks' => function($query) use ($exam) {
                $query->where('exam_id', $exam->id);
            }])
            ->get();

        $pdf = Pdf::loadView('teacher.marks.pdf', compact('exam', 'students', 'teacher'));
        
        return $pdf->download($exam->title . '_Results.pdf');
    }

    private function calculateGrade(float $percentage, bool $isAbsent = false): string
    {
        if ($isAbsent) {
            return 'AB';
        }

        if ($percentage >= 90) return 'A+';
        if ($percentage >= 80) return 'A';
        if ($percentage >= 70) return 'B+';
        if ($percentage >= 60) return 'B';
        if ($percentage >= 50) return 'C+';
        if ($percentage >= 40) return 'C';
        return 'F';
    }
}
