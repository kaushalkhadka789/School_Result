@extends('layouts.teacher')

@section('title', 'Assign Marks')

@section('content')
<div class="space-y-6">
    <div class="bg-white overflow-hidden shadow-sm rounded-lg">
        <div class="p-6">
            <h1 class="text-2xl font-bold text-gray-900">Assign / Edit Marks</h1>
            <p class="text-gray-600">Choose an exam to enter marks for your students.</p>
        </div>
    </div>

    <div class="bg-white overflow-hidden shadow-sm rounded-lg">
        <div class="p-6">
            <ul class="divide-y divide-gray-200">
                @forelse($exams as $exam)
                    <li class="py-3 flex items-center justify-between">
                        <div>
                            <p class="font-medium text-gray-900">{{ $exam->title }}</p>
                            <p class="text-sm text-gray-500">{{ $exam->course->name }} • {{ $exam->schoolClass->name }} {{ $exam->schoolClass->section }}</p>
                        </div>
                        <div>
                            <a href="{{ route('teacher.marks.show', $exam) }}" class="inline-flex items-center px-3 py-1.5 text-sm rounded-md bg-blue-600 text-white hover:bg-blue-700">Enter Marks</a>
                        </div>
                    </li>
                @empty
                    <li class="py-4 text-gray-500">No exams available.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
@endsection


