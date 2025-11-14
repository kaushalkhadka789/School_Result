@extends('admin.layouts.app')

@section('title', 'Add New Teacher')
@section('header', 'Add New Teacher')

@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('admin.teachers.index') }}">Teachers</a>
    </li>
    <li class="breadcrumb-item active">Add New</li>
@endsection

@section('content')
    <div class="max-w-4xl mx-auto">
        <form action="{{ route('admin.teachers.store') }}" method="POST" enctype="multipart/form-data">
            @include('admin.teachers._form')
        </form>
    </div>
@endsection
