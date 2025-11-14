@extends('layouts.student')

@section('title', 'My Profile')

@section('content')
<div class="space-y-6">
    <div class="bg-white overflow-hidden shadow-sm rounded-lg">
        <div class="p-6">
            <h1 class="text-2xl font-bold text-gray-900">Profile</h1>
            <p class="text-gray-600">View your profile details. Some fields may be read-only.</p>
        </div>
    </div>

    <div class="bg-white overflow-hidden shadow-sm rounded-lg">
        <div class="p-6 space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Name</label>
                    <input type="text" class="mt-1 block w-full rounded-md border-gray-300" value="{{ $student->user->name }}" readonly>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Email</label>
                    <input type="email" class="mt-1 block w-full rounded-md border-gray-300" value="{{ $student->user->email }}" readonly>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Student ID</label>
                    <input type="text" class="mt-1 block w-full rounded-md border-gray-300" value="{{ $student->student_id }}" readonly>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Class</label>
                    <input type="text" class="mt-1 block w-full rounded-md border-gray-300" value="{{ optional($student->schoolClass)->name }} {{ optional($student->schoolClass)->section }}" readonly>
                </div>
            </div>

            <form method="POST" action="{{ route('profile.update') }}" class="space-y-4">
                @csrf
                @method('PATCH')
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Phone</label>
                        <input name="phone" type="text" class="mt-1 block w-full rounded-md border-gray-300" value="{{ old('phone', $student->user->phone) }}">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Address</label>
                        <input name="address" type="text" class="mt-1 block w-full rounded-md border-gray-300" value="{{ old('address', $student->user->address) }}">
                    </div>
                </div>
                <div class="flex justify-end">
                    <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700">Save Changes</button>
                </div>
            </form>

            <p class="text-xs text-gray-500">For changes to class, roll number, or student ID, please contact the administrator.</p>
        </div>
    </div>
</div>
@endsection
