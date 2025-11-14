<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Subject;
use App\Models\ClassLevel;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // Get statistics
        $stats = [
            'teachers' => User::role('teacher')->count(),
            'students' => User::role('student')->count(),
            'subjects' => Subject::count(),
            'classes' => ClassLevel::count(),
        ];

        // Get recent students (last 5)
        $recentStudents = User::role('student')
            ->with('classLevel')
            ->latest()
            ->take(5)
            ->get();

        // Get recent teachers (last 5)
        $recentTeachers = User::role('teacher')
            ->withCount('teachingSubjects')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentStudents', 'recentTeachers'));
    }

    /**
     * Display a listing of students.
     */
    /**
     * Display a listing of students.
     */
    public function students()
    {
        $students = User::role('student')
            ->with('classLevel')
            ->latest()
            ->paginate(15);
            
        $classes = ClassLevel::all();
            
        return view('admin.students.index', compact('students', 'classes'));
    }

    /**
     * Display a listing of teachers.
     */
    public function teachers()
    {
        $teachers = User::role('teacher')
            ->with(['teachingSubjects', 'classTeacher'])
            ->latest()
            ->paginate(10);
            
        $subjects = Subject::all();
        
        return view('admin.teachers.index', compact('teachers', 'subjects'));
    }

    /**
     * Show the form for creating a new teacher.
     */
    public function createTeacher()
    {
        $subjects = Subject::all();
        return view('admin.teachers.create', compact('subjects'));
    }

    /**
     * Store a newly created teacher in storage.
     */
    public function storeTeacher(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'phone' => 'nullable|string|max:20',
            'password' => 'required|string|min:8|confirmed',
            'is_active' => 'boolean',
            'subjects' => 'nullable|array',
            'subjects.*' => 'exists:subjects,id',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'password' => Hash::make($validated['password']),
            'is_active' => $validated['is_active'] ?? true,
        ]);

        $user->assignRole('teacher');
        
        if (isset($validated['subjects'])) {
            $user->teachingSubjects()->sync($validated['subjects']);
        }

        return redirect()->route('admin.teachers.index')
            ->with('success', 'Teacher created successfully.');
    }

    /**
     * Show the form for editing the specified teacher.
     */
    public function editTeacher($id)
    {
        $teacher = User::role('teacher')->findOrFail($id);
        $subjects = Subject::all();
        $teacher->load('teachingSubjects');
        
        return view('admin.teachers.edit', compact('teacher', 'subjects'));
    }

    /**
     * Update the specified teacher in storage.
     */
    public function updateTeacher(Request $request, $id)
    {
        $teacher = User::role('teacher')->findOrFail($id);
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users')->ignore($teacher->id),
            ],
            'phone' => 'nullable|string|max:20',
            'is_active' => 'boolean',
            'subjects' => 'nullable|array',
            'subjects.*' => 'exists:subjects,id',
        ]);

        // Only validate password if it's being updated
        if ($request->filled('password')) {
            $request->validate([
                'password' => 'required|string|min:8|confirmed',
            ]);
            $validated['password'] = Hash::make($request->password);
        }

        $teacher->update($validated);
        
        // Sync subjects if they were provided
        if (isset($validated['subjects'])) {
            $teacher->teachingSubjects()->sync($validated['subjects']);
        } elseif ($request->has('subjects')) {
            // If subjects is not set but was in the request (all checkboxes unchecked)
            $teacher->teachingSubjects()->detach();
        }

        return redirect()->route('admin.teachers.index')
            ->with('success', 'Teacher updated successfully.');
    }

    /**
     * Remove the specified teacher from storage.
     */
    public function destroyTeacher($id)
    {
        $teacher = User::role('teacher')->findOrFail($id);
        
        // Prevent deleting the last admin
        if ($teacher->id === auth()->id()) {
            return back()->with('error', 'You cannot delete your own account.');
        }
        
        // Detach relationships
        $teacher->teachingSubjects()->detach();
        
        // Delete the teacher
        $teacher->delete();
        
        return redirect()->route('admin.teachers.index')
            ->with('success', 'Teacher deleted successfully.');
    }

    /**
     * Store a newly created student in storage.
     */
    public function storeStudent(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'class_level_id' => 'required|exists:class_levels,id',
            'roll_number' => 'required|string|unique:users,roll_number',
        ]);

        $student = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'class_level_id' => $validated['class_level_id'],
            'roll_number' => $validated['roll_number'],
        ]);

        $student->assignRole('student');

        return redirect()->route('admin.students')->with('success', 'Student created successfully');
    }
}
