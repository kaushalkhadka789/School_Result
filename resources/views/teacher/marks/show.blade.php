@extends('layouts.teacher')

@section('title', 'Manage Marks - ' . $exam->title)

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="bg-white overflow-hidden shadow-sm rounded-lg">
        <div class="p-6 bg-white border-b border-gray-200">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">{{ $exam->title }}</h1>
                    <p class="text-gray-600">{{ $exam->course->name }} • {{ $exam->schoolClass->name }} - {{ $exam->schoolClass->section }}</p>
                    <p class="text-sm text-gray-500">Exam Date: {{ $exam->exam_date->format('M d, Y') }} • Total Marks: {{ $exam->total_marks }}</p>
                </div>
                <div class="flex space-x-3">
                    <a href="{{ route('teacher.marks.export-pdf', $exam) }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                        Export PDF
                    </a>
                    <a href="{{ route('teacher.marks.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                        Back to Exams
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Marks Form -->
    <div class="bg-white overflow-hidden shadow-sm rounded-lg">
        <div class="p-6">
            <form method="POST" action="{{ route('teacher.marks.store', $exam) }}">
                @csrf
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Student</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Roll Number</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Marks Obtained</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Absent</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Grade</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Remarks</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($students as $student)
                                @php
                                    $mark = $student->marks->first();
                                @endphp
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">{{ $student->user->name }}</div>
                                        <div class="text-sm text-gray-500">{{ $student->student_id }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ $student->roll_number }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <input type="hidden" name="marks[{{ $loop->index }}][student_id]" value="{{ $student->id }}">
                                        <input type="number" 
                                               name="marks[{{ $loop->index }}][marks_obtained]" 
                                               value="{{ $mark ? $mark->marks_obtained : '' }}"
                                               min="0" 
                                               max="{{ $exam->total_marks }}" 
                                               step="0.01"
                                               class="w-20 px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500 text-sm">
                                        <span class="text-sm text-gray-500">/ {{ $exam->total_marks }}</span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <input type="checkbox" 
                                               name="marks[{{ $loop->index }}][is_absent]" 
                                               value="1"
                                               {{ $mark && $mark->is_absent ? 'checked' : '' }}
                                               class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if($mark)
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                                {{ $mark->grade === 'A+' || $mark->grade === 'A' ? 'bg-green-100 text-green-800' : 
                                                   ($mark->grade === 'B+' || $mark->grade === 'B' ? 'bg-blue-100 text-blue-800' : 
                                                   ($mark->grade === 'C+' || $mark->grade === 'C' ? 'bg-yellow-100 text-yellow-800' : 
                                                   ($mark->grade === 'AB' ? 'bg-gray-100 text-gray-800' : 'bg-red-100 text-red-800'))) }}">
                                                {{ $mark->grade }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <input type="text" 
                                               name="marks[{{ $loop->index }}][remarks]" 
                                               value="{{ $mark ? $mark->remarks : '' }}"
                                               placeholder="Optional remarks"
                                               class="w-32 px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500 text-sm">
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-6 flex justify-end">
                    <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Save Marks
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
