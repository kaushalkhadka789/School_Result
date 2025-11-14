@extends('layouts.teacher')

@section('title', 'My Classes')

@section('content')
<div class="space-y-6">
    <div class="bg-white overflow-hidden shadow-sm rounded-lg">
        <div class="p-6">
            <h1 class="text-2xl font-bold text-gray-900">My Classes</h1>
            <p class="text-gray-600">View students in your assigned classes.</p>
        </div>
    </div>

    @foreach($teacher->classes as $class)
        <div class="bg-white overflow-hidden shadow-sm rounded-lg">
            <div class="p-6 space-y-4">
                <div class="flex items-center justify-between">
                    <h2 class="text-xl font-semibold text-gray-900">{{ $class->name }} {{ $class->section }} — {{ $class->course->name }}</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead>
                            <tr>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Student</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Student ID</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Roll</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($class->students as $student)
                                <tr>
                                    <td class="px-4 py-2">{{ $student->user->name }}</td>
                                    <td class="px-4 py-2">{{ $student->student_id }}</td>
                                    <td class="px-4 py-2">{{ $student->roll_number }}</td>
                                </tr>
                            @empty
                                <tr><td class="px-4 py-4 text-gray-500" colspan="3">No students enrolled.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection


