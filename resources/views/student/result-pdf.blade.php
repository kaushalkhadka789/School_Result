<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $student->user->name }} - {{ $exam->title }} Result</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #333; padding-bottom: 20px; }
        .student-info { margin-bottom: 20px; }
        .exam-info { margin-bottom: 20px; }
        .result-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .result-table th, .result-table td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        .result-table th { background-color: #f2f2f2; }
        .grade { font-weight: bold; font-size: 18px; }
        .pass { color: green; }
        .fail { color: red; }
        .footer { margin-top: 30px; text-align: center; font-size: 12px; color: #666; }
    </style>
</head>
<body>
    <div class="header">
        <h1>School Management System</h1>
        <h2>Exam Result Certificate</h2>
    </div>

    <div class="student-info">
        <h3>Student Information</h3>
        <p><strong>Name:</strong> {{ $student->user->name }}</p>
        <p><strong>Student ID:</strong> {{ $student->student_id }}</p>
        <p><strong>Class:</strong> {{ $student->schoolClass->name }} - {{ $student->schoolClass->section }}</p>
        <p><strong>Roll Number:</strong> {{ $student->roll_number }}</p>
    </div>

    <div class="exam-info">
        <h3>Exam Information</h3>
        <p><strong>Exam Title:</strong> {{ $exam->title }}</p>
        <p><strong>Course:</strong> {{ $exam->course->name }}</p>
        <p><strong>Exam Date:</strong> {{ $exam->exam_date->format('F d, Y') }}</p>
        <p><strong>Exam Type:</strong> {{ ucfirst($exam->exam_type) }}</p>
    </div>

    <table class="result-table">
        <tr>
            <th>Total Marks</th>
            <th>Marks Obtained</th>
            <th>Percentage</th>
            <th>Grade</th>
            <th>Status</th>
        </tr>
        <tr>
            <td>{{ $mark->total_marks }}</td>
            <td>{{ $mark->is_absent ? 'Absent' : $mark->marks_obtained }}</td>
            <td>{{ $mark->is_absent ? 'N/A' : $mark->percentage . '%' }}</td>
            <td class="grade">{{ $mark->grade }}</td>
            <td class="{{ $mark->percentage >= $exam->passing_marks ? 'pass' : 'fail' }}">
                {{ $mark->percentage >= $exam->passing_marks ? 'PASSED' : 'FAILED' }}
            </td>
        </tr>
    </table>

    @if($mark->remarks)
        <div>
            <h3>Remarks</h3>
            <p>{{ $mark->remarks }}</p>
        </div>
    @endif

    <div class="footer">
        <p>Generated on {{ now()->format('F d, Y \a\t g:i A') }}</p>
        <p>This is a computer-generated document and does not require a signature.</p>
    </div>
</body>
</html>
