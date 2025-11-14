@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('header', 'Dashboard')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Total Students Card -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-indigo-100 text-indigo-600">
                <i class="fas fa-user-graduate text-2xl"></i>
            </div>
            <div class="ml-4">
                <h3 class="text-gray-500 text-sm font-medium">Total Students</h3>
                <p class="text-2xl font-semibold text-gray-800">{{ $stats['students'] ?? 0 }}</p>
            </div>
        </div>
        <div class="mt-4">
            <a href="{{ route('admin.students.index') }}" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">View all</a>
        </div>
    </div>

    <!-- Total Teachers Card -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-green-100 text-green-600">
                <i class="fas fa-chalkboard-teacher text-2xl"></i>
            </div>
            <div class="ml-4">
                <h3 class="text-gray-500 text-sm font-medium">Total Teachers</h3>
                <p class="text-2xl font-semibold text-gray-800">{{ $stats['teachers'] ?? 0 }}</p>
            </div>
        </div>
        <div class="mt-4">
            <a href="{{ route('admin.teachers.index') }}" class="text-green-600 hover:text-green-800 text-sm font-medium">View all</a>
        </div>
    </div>

    <!-- Total Classes Card -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                <i class="fas fa-chalkboard text-2xl"></i>
            </div>
            <div class="ml-4">
                <h3 class="text-gray-500 text-sm font-medium">Total Classes</h3>
                <p class="text-2xl font-semibold text-gray-800">{{ $stats['classes'] ?? 0 }}</p>
            </div>
        </div>
        <div class="mt-4">
            <a href="{{ route('admin.classes.index') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">View all</a>
        </div>
    </div>

    <!-- Total Subjects Card -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-yellow-100 text-yellow-600">
                <i class="fas fa-book text-2xl"></i>
            </div>
            <div class="ml-4">
                <h3 class="text-gray-500 text-sm font-medium">Total Subjects</h3>
                <p class="text-2xl font-semibold text-gray-800">{{ $stats['subjects'] ?? 0 }}</p>
            </div>
        </div>
        <div class="mt-4">
            <a href="{{ route('admin.subjects.index') }}" class="text-yellow-600 hover:text-yellow-800 text-sm font-medium">View all</a>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
    <!-- Recent Students -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">Recent Students</h3>
        </div>
        <div class="divide-y divide-gray-200">
            @forelse($recentStudents as $student)
                <div class="px-6 py-4 flex items-center hover:bg-gray-50">
                    <div class="flex-shrink-0 h-10 w-10 rounded-full bg-indigo-100 flex items-center justify-center">
                        <span class="text-indigo-600 font-medium">{{ substr($student->name, 0, 1) }}</span>
                    </div>
                    <div class="ml-4">
                        <h4 class="text-sm font-medium text-gray-900">{{ $student->name }}</h4>
                        <p class="text-sm text-gray-500">{{ $student->classLevel->name ?? 'N/A' }}</p>
                    </div>
                    <div class="ml-auto">
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                            {{ $student->roll_number }}
                        </span>
                    </div>
                </div>
            @empty
                <div class="px-6 py-4 text-center text-gray-500">
                    No students found.
                </div>
            @endforelse
        </div>
        <div class="bg-gray-50 px-6 py-3 text-right">
            <a href="{{ route('admin.students.index') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-500">View all students</a>
        </div>
    </div>

    <!-- Recent Teachers -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">Recent Teachers</h3>
        </div>
        <div class="divide-y divide-gray-200">
            @forelse($recentTeachers as $teacher)
                <div class="px-6 py-4 flex items-center hover:bg-gray-50">
                    <div class="flex-shrink-0 h-10 w-10 rounded-full bg-green-100 flex items-center justify-center">
                        <span class="text-green-600 font-medium">{{ substr($teacher->name, 0, 1) }}</span>
                    </div>
                    <div class="ml-4">
                        <h4 class="text-sm font-medium text-gray-900">{{ $teacher->name }}</h4>
                        <p class="text-sm text-gray-500">
                            {{ $teacher->teachingSubjects->count() }} subjects
                        </p>
                    </div>
                    <div class="ml-auto">
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                            Teacher
                        </span>
                    </div>
                </div>
            @empty
                <div class="px-6 py-4 text-center text-gray-500">
                    No teachers found.
                </div>
            @endforelse
        </div>
        <div class="bg-gray-50 px-6 py-3 text-right">
            <a href="{{ route('admin.teachers.index') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-500">View all teachers</a>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="bg-white rounded-lg shadow p-6">
    <h3 class="text-lg font-medium text-gray-900 mb-4">Quick Actions</h3>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <a href="{{ route('admin.students.index') }}" class="flex flex-col items-center justify-center p-6 border border-gray-200 rounded-lg hover:bg-gray-50">
            <div class="p-3 rounded-full bg-indigo-100 text-indigo-600 mb-3">
                <i class="fas fa-user-plus text-xl"></i>
            </div>
            <span class="text-sm font-medium text-gray-900">Add Student</span>
        </a>
        <a href="{{ route('admin.teachers.create') }}" class="flex flex-col items-center justify-center p-6 border border-gray-200 rounded-lg hover:bg-gray-50">
            <div class="p-3 rounded-full bg-green-100 text-green-600 mb-3">
                <i class="fas fa-chalkboard-teacher text-xl"></i>
            </div>
            <span class="text-sm font-medium text-gray-900">Add Teacher</span>
        </a>
        <a href="#" class="flex flex-col items-center justify-center p-6 border border-gray-200 rounded-lg hover:bg-gray-50">
            <div class="p-3 rounded-full bg-blue-100 text-blue-600 mb-3">
                <i class="fas fa-chalkboard text-xl"></i>
            </div>
            <span class="text-sm font-medium text-gray-900">Add Class</span>
        </a>
        <a href="#" class="flex flex-col items-center justify-center p-6 border border-gray-200 rounded-lg hover:bg-gray-50">
            <div class="p-3 rounded-full bg-yellow-100 text-yellow-600 mb-3">
                <i class="fas fa-book text-xl"></i>
            </div>
            <span class="text-sm font-medium text-gray-900">Add Subject</span>
        </a>
    </div>
</div>

@push('scripts')
<script>
    // Any additional dashboard-specific JavaScript can go here
    document.addEventListener('DOMContentLoaded', function() {
        console.log('Dashboard loaded');
    });
</script>
@endpush
@endsection

