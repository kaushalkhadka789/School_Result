<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Teacher\TeacherDashboardController;
use App\Http\Controllers\Teacher\MarkController;
use App\Http\Controllers\Teacher\ExamController as TeacherExamController;
use App\Http\Controllers\Student\StudentDashboardController;
use App\Http\Controllers\Student\ResultController;
use App\Http\Controllers\Student\ProfileController as StudentProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

// Authentication routes
require __DIR__.'/auth.php';

// Protected routes with role-based access
Route::middleware(['auth', 'verified'])->group(function () {
    // Admin routes
    Route::prefix('admin')->name('admin.')->middleware(['role:admin'])->group(function () {
        // Dashboard
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        
        // Teachers Management
        Route::prefix('teachers')->name('teachers.')->group(function () {
            Route::get('/', [AdminDashboardController::class, 'teachers'])->name('index');
            Route::get('/create', [AdminDashboardController::class, 'createTeacher'])->name('create');
            Route::post('/', [AdminDashboardController::class, 'storeTeacher'])->name('store');
            Route::get('/{teacher}/edit', [AdminDashboardController::class, 'editTeacher'])->name('edit');
            Route::put('/{teacher}', [AdminDashboardController::class, 'updateTeacher'])->name('update');
            Route::delete('/{teacher}', [AdminDashboardController::class, 'destroyTeacher'])->name('destroy');
        });
        
        // Students Management
        Route::prefix('students')->name('students.')->group(function () {
            Route::get('/', [AdminDashboardController::class, 'index'])->name('index');
        });
        
        // Classes Management
        Route::prefix('classes')->name('classes.')->group(function () {
            Route::get('/', [AdminDashboardController::class, 'classes'])->name('index');
            Route::post('/', [AdminDashboardController::class, 'storeClass'])->name('store');
        });
        
        // Subjects Management
        Route::prefix('subjects')->name('subjects.')->group(function () {
            Route::get('/', [AdminDashboardController::class, 'subjects'])->name('index');
            Route::post('/', [AdminDashboardController::class, 'storeSubject'])->name('store');
        });
    });

    // Teacher routes
    Route::middleware(['role:teacher'])->prefix('teacher')->name('teacher.')->group(function () {
        Route::get('/dashboard', [TeacherDashboardController::class, 'index'])->name('dashboard');
        Route::get('/courses', [TeacherDashboardController::class, 'courses'])->name('courses');
        Route::get('/classes', [TeacherDashboardController::class, 'classes'])->name('classes');
        Route::get('/exams', [TeacherDashboardController::class, 'exams'])->name('exams');

        // Exam management
        Route::get('/exams/create', [TeacherExamController::class, 'create'])->name('exams.create');
        Route::post('/exams', [TeacherExamController::class, 'store'])->name('exams.store');
        Route::get('/exams/{exam}/edit', [TeacherExamController::class, 'edit'])->name('exams.edit');
        Route::put('/exams/{exam}', [TeacherExamController::class, 'update'])->name('exams.update');
        Route::delete('/exams/{exam}', [TeacherExamController::class, 'destroy'])->name('exams.destroy');

        // Mark management
        Route::get('/marks', [MarkController::class, 'index'])->name('marks.index');
        Route::get('/marks/{exam}', [MarkController::class, 'show'])->name('marks.show');
        Route::post('/marks/{exam}', [MarkController::class, 'store'])->name('marks.store');
        Route::get('/marks/{exam}/export-pdf', [MarkController::class, 'exportPdf'])->name('marks.export-pdf');
    });

    // Student routes
    Route::middleware(['role:student'])->prefix('student')->name('student.')->group(function () {
        Route::get('/dashboard', [StudentDashboardController::class, 'index'])->name('dashboard');
        Route::get('/profile', [StudentDashboardController::class, 'profile'])->name('profile');
        Route::get('/results', [StudentDashboardController::class, 'results'])->name('results');
        Route::get('/courses', [StudentDashboardController::class, 'courses'])->name('courses');

        // Profile management
        Route::get('/profile/edit', [StudentProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile', [StudentProfileController::class, 'update'])->name('profile.update');
        Route::patch('/profile/password', [StudentProfileController::class, 'updatePassword'])->name('profile.password');

        // Result management
        Route::get('/results/{exam}', [ResultController::class, 'show'])->name('results.show');
        Route::get('/results/{exam}/download', [ResultController::class, 'downloadPdf'])->name('results.download-pdf');
        Route::get('/results/download/all', [ResultController::class, 'downloadAllResults'])->name('results.download-all');
    });

    // Profile routes (all roles)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
