@extends('layouts.student')

@section('title', 'My Courses')

@section('content')
<div class="space-y-6">
    <div class="bg-white overflow-hidden shadow-sm rounded-lg">
        <div class="p-6">
            <h1 class="text-2xl font-bold text-gray-900">Enrolled Courses</h1>
            <p class="text-gray-600">Overview of your subjects and performance.</p>
        </div>
    </div>

    @if(isset($courseResults) && $courseResults->count())
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($courseResults as $courseName => $summary)
                <div class="bg-white overflow-hidden shadow-sm rounded-lg">
                    <div class="p-6 space-y-2">
                        <h2 class="text-xl font-semibold text-gray-900">{{ $courseName }}</h2>
                        <p class="text-sm text-gray-600">Total Exams: <span class="font-medium">{{ $summary['total_exams'] }}</span></p>
                        <p class="text-sm text-gray-600">Average %: <span class="font-medium">{{ number_format($summary['average_percentage'] ?? 0, 1) }}</span></p>
                        <p class="text-sm text-gray-600">Best Grade: <span class="font-medium">{{ $summary['best_grade'] ?? 'N/A' }}</span></p>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="bg-white overflow-hidden shadow-sm rounded-lg">
            <div class="p-6 text-gray-600">No course performance data yet.</div>
        </div>
    @endif
</div>
@endsection

