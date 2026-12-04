@extends('layouts.app')

@section('content')
    <h1>{{ $student->name }}</h1>
    <p><strong>Email:</strong> {{ $student->email }}</p>
    <p><strong>Course Code:</strong> {{ $student->course_code ?? 'N/A' }}</p>
    <p>
        <a href="{{ route('students.edit', $student) }}">Edit</a> |
        <a href="{{ route('students.index') }}">Back to Students</a>
    </p>
@endsection
