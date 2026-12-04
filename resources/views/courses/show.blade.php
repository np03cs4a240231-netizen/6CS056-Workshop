@extends('layouts.app')

@section('content')
    <h1>{{ $course->title }}</h1>
    <p><strong>Code:</strong> {{ $course->code ?? 'N/A' }}</p>
    <p><strong>Description:</strong> {{ $course->description ?? 'N/A' }}</p>
    <p>
        <a href="{{ route('courses.edit', $course) }}">Edit</a> |
        <a href="{{ route('courses.index') }}">Back to Courses</a>
    </p>
@endsection