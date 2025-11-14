@extends('layouts.teacher')

@section('title', 'My Exams')

@section('content')
<div class="space-y-6">
    <div class="bg-white overflow-hidden shadow-sm rounded-lg">
        <div class="p-6">
            <h1 class="text-2xl font-bold text-gray-900">My Exams</h1>
            <p class="text-gray-600">Manage the exams you are responsible for.</p>
        </div>
    </div>

    <div class="bg-white overflow-hidden shadow-sm rounded-lg">
        <div class="p-6">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead>
                        <tr>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Title</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Course</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Class</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                            <th class="px-4 py-2"></th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($exams as $exam)
                            <tr>
                                <td class="px-4 py-2">{{ $exam->title }}</td>
                                <td class="px-4 py-2">{{ $exam->course->name }}</td>
                                <td class="px-4 py-2">{{ $exam->schoolClass->name }} {{ $exam->schoolClass->section }}</td>
                                <td class="px-4 py-2">{{ $exam->exam_date->format('M d, Y') }}</td>
                                <td class="px-4 py-2 text-right">
                                    <a href="{{ route('teacher.marks.show', $exam) }}" class="inline-flex items-center px-3 py-1.5 text-sm rounded-md bg-blue-600 text-white hover:bg-blue-700">Assign / Edit Marks</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td class="px-4 py-4 text-gray-500" colspan="5">No exams found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection


