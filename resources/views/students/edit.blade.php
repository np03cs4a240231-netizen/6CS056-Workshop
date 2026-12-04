@extends('layouts.app')

@section('content')
    <h1>Edit Student</h1>

    <form action="{{ route('students.update', $student) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="field">
            <label for="name">Name</label>
            <input id="name" type="text" name="name" value="{{ old('name', $student->name) }}" required>
        </div>

        <div class="field">
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email', $student->email) }}" required>
        </div>

        <div class="field">
            <label for="course_code">Course Code</label>
            <input id="course_code" type="text" name="course_code" value="{{ old('course_code', $student->course_code) }}">
        </div>

        <button type="submit">Update Student</button>
    </form>
@endsection