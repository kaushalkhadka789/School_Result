@extends('admin.layouts.app')

@section('title', 'Edit Teacher: ' . $teacher->name)
@section('header', 'Edit Teacher: ' . $teacher->name)

@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('admin.teachers.index') }}">Teachers</a>
    </li>
    <li class="breadcrumb-item active">Edit: {{ $teacher->name }}</li>
@endsection

@section('content')
    <div class="max-w-4xl mx-auto">
        <form action="{{ route('admin.teachers.update', $teacher->id) }}" method="POST" enctype="multipart/form-data">
            @method('PUT')
            @include('admin.teachers._form')
            
            @if(request()->has('change_password'))
                <input type="hidden" name="change_password" value="1">
            @endif
        </form>
    </div>
@endsection
