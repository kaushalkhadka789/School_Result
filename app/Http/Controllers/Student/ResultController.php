<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Mark;
use App\Models\Exam;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class ResultController extends Controller
{
    public function show(Exam $exam)
    {
        $user = Auth::user();
        $student = Student::where('user_id', $user->id)->first();
        
        $mark = Mark::where('student_id', $student->id)
            ->where('exam_id', $exam->id)
            ->with(['exam.course', 'exam.schoolClass'])
            ->first();
        
        if (!$mark) {
            return redirect()->route('student.results')
                ->with('error', 'Result not found for this exam.');
        }

        return view('student.result-detail', compact('student', 'mark', 'exam'));
    }

    public function downloadPdf(Exam $exam)
    {
        $user = Auth::user();
        $student = Student::where('user_id', $user->id)->first();
        
        $mark = Mark::where('student_id', $student->id)
            ->where('exam_id', $exam->id)
            ->with(['exam.course', 'exam.schoolClass'])
            ->first();
        
        if (!$mark) {
            return redirect()->route('student.results')
                ->with('error', 'Result not found for this exam.');
        }

        $pdf = Pdf::loadView('student.result-pdf', compact('student', 'mark', 'exam'));
        
        return $pdf->download($student->user->name . '_' . $exam->title . '_Result.pdf');
    }

    public function downloadAllResults()
    {
        $user = Auth::user();
        $student = Student::where('user_id', $user->id)->first();
        
        $marks = Mark::where('student_id', $student->id)
            ->with(['exam.course', 'exam.schoolClass'])
            ->orderBy('created_at', 'desc')
            ->get();
        
        if ($marks->isEmpty()) {
            return redirect()->route('student.results')
                ->with('error', 'No results found to download.');
        }

        $pdf = Pdf::loadView('student.all-results-pdf', compact('student', 'marks'));
        
        return $pdf->download($student->user->name . '_All_Results.pdf');
    }
}
