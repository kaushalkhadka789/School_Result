<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Teacher;
use App\Models\Student;
use App\Models\Course;
use App\Models\SchoolClass;
use App\Models\Exam;
use App\Models\Mark;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create roles if they don't exist
        $adminRole = \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'admin']);
        $teacherRole = \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'teacher']);
        $studentRole = \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'student']);

        // Create Admin User
        $adminUser = User::firstOrCreate(
            ['email' => 'admin@bidhyalaya.edu.np'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'role' => User::ROLE_ADMIN,
                'is_active' => true,
            ]
        );
        
        // Assign admin role to admin user
        if (!$adminUser->hasRole('admin')) {
            $adminUser->assignRole('admin');
        }

        // Create Teacher User
        $teacherUser = User::firstOrCreate(
            ['email' => 'teacher@bidhyalaya.edu.np'],
            [
                'name' => 'Teacher User',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'role' => User::ROLE_TEACHER,
                'is_active' => true,
            ]
        );
        
        // Assign teacher role
        if (!$teacherUser->hasRole('teacher')) {
            $teacherUser->assignRole('teacher');
        }

        // Create Student User
        $studentUser = User::firstOrCreate(
            ['email' => 'student@bidhyalaya.edu.np'],
            [
                'name' => 'Student User',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'role' => User::ROLE_STUDENT,
                'is_active' => true,
            ]
        );
        
        // Assign student role
        if (!$studentUser->hasRole('student')) {
            $studentUser->assignRole('student');
        }

        // Teacher Profile
        $teacher = Teacher::firstOrCreate(
            ['user_id' => $teacherUser->id],
            [
                'employee_id' => 'T-1001',
                'qualification' => 'MSc Mathematics',
                'specialization' => 'Mathematics',
                'joining_date' => now()->toDateString(),
                'phone' => '9876543210',
                'address' => 'Kathmandu, Nepal',
                'status' => 'active',
            ]
        );

        // Course
        $course = Course::firstOrCreate(
            ['code' => 'MATH101'],
            [
                'name' => 'Mathematics 101',
                'description' => 'Introductory Mathematics course',
                'credits' => 4,
                'duration_hours' => 60,
                'is_active' => true,
            ]
        );

        // Class
        $class = SchoolClass::firstOrCreate(
            ['name' => 'Grade 10', 'section' => 'A'],
            [
                'course_id' => $course->id,
                'academic_year' => date('Y') . '-' . (date('Y') + 1),
                'max_students' => 40,
                'room_number' => '101',
                'is_active' => true,
            ]
        );

        // Assign teacher to course & class
        $teacher->courses()->syncWithoutDetaching([$course->id]);
        $teacher->classes()->syncWithoutDetaching([$class->id]);

        // Student Profile
        $student = Student::firstOrCreate(
            ['user_id' => $studentUser->id],
            [
                'student_id' => 'S-2001',
                'class_id' => $class->id,
                'roll_number' => '10',
                'admission_date' => now()->toDateString(),
                'guardian_name' => 'Parent Name',
                'guardian_phone' => '1234567890',
                'guardian_email' => 'parent@example.com',
            ]
        );

        // Exam
        $exam = Exam::firstOrCreate(
            ['title' => 'Midterm Exam', 'class_id' => $class->id],
            [
                'description' => 'Mathematics Midterm',
                'course_id' => $course->id,
                'teacher_id' => $teacher->id,
                'exam_date' => now()->toDateString(),
                'start_time' => now()->toDateTimeString(),
                'end_time' => now()->addHours(2)->toDateTimeString(),
                'total_marks' => 100,
                'passing_marks' => 40,
                'exam_type' => Exam::TYPE_MIDTERM,
                'is_published' => true,
            ]
        );

        // Mark Record for Student
        Mark::firstOrCreate(
            ['student_id' => $student->id, 'exam_id' => $exam->id],
            [
                'marks_obtained' => 78,
                'total_marks' => 100,
                'percentage' => 78,
                'grade' => 'A',
                'remarks' => 'Good performance',
                'is_absent' => false,
            ]
        );
    }
}
