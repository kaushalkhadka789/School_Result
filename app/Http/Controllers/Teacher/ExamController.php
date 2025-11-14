<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Teacher;
use App\Models\Exam;
use App\Models\Course;
use App\Models\SchoolClass;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ExamController extends Controller
{
    public function create()
    {
        $user = Auth::user();
        $teacher = Teacher::where('user_id', $user->id)->with(['courses', 'classes'])->first();
        
        return view('teacher.exams.create', compact('teacher'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        $teacher = Teacher::where('user_id', $user->id)->first();

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'course_id' => 'required|exists:courses,id',
            'class_id' => 'required|exists:school_classes,id',
            'exam_date' => 'required|date|after:today',
            'start_time' => 'required',
            'end_time' => 'required|after:start_time',
            'total_marks' => 'required|numeric|min:1',
            'passing_marks' => 'required|numeric|min:1|lte:total_marks',
            'exam_type' => 'required|in:midterm,final,quiz,assignment',
        ]);

        Exam::create([
            'title' => $request->title,
            'description' => $request->description,
            'course_id' => $request->course_id,
            'class_id' => $request->class_id,
            'teacher_id' => $teacher->id,
            'exam_date' => $request->exam_date,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'total_marks' => $request->total_marks,
            'passing_marks' => $request->passing_marks,
            'exam_type' => $request->exam_type,
            'is_published' => false,
        ]);

        return redirect()->route('teacher.exams')
            ->with('success', 'Exam created successfully.');
    }

    public function edit(Exam $exam)
    {
        $user = Auth::user();
        $teacher = Teacher::where('user_id', $user->id)->with(['courses', 'classes'])->first();
        
        if ($exam->teacher_id !== $teacher->id) {
            abort(403, 'Unauthorized access to this exam.');
        }

        return view('teacher.exams.edit', compact('exam', 'teacher'));
    }

    public function update(Request $request, Exam $exam)
    {
        $user = Auth::user();
        $teacher = Teacher::where('user_id', $user->id)->first();
        
        if ($exam->teacher_id !== $teacher->id) {
            abort(403, 'Unauthorized access to this exam.');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'course_id' => 'required|exists:courses,id',
            'class_id' => 'required|exists:school_classes,id',
            'exam_date' => 'required|date',
            'start_time' => 'required',
            'end_time' => 'required|after:start_time',
            'total_marks' => 'required|numeric|min:1',
            'passing_marks' => 'required|numeric|min:1|lte:total_marks',
            'exam_type' => 'required|in:midterm,final,quiz,assignment',
            'is_published' => 'boolean',
        ]);

        $exam->update($request->all());

        return redirect()->route('teacher.exams')
            ->with('success', 'Exam updated successfully.');
    }

    public function destroy(Exam $exam)
    {
        $user = Auth::user();
        $teacher = Teacher::where('user_id', $user->id)->first();
        
        if ($exam->teacher_id !== $teacher->id) {
            abort(403, 'Unauthorized access to this exam.');
        }

        $exam->delete();

        return redirect()->route('teacher.exams')
            ->with('success', 'Exam deleted successfully.');
    }
}
