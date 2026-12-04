@extends('layouts.app')

@section('content')
    <h1>Edit Course</h1>

    <form action="{{ route('courses.update', $course) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="field">
            <label for="title">Title</label>
            <input id="title" type="text" name="title" value="{{ old('title', $course->title) }}" required>
        </div>

        <div class="field">
            <label for="code">Code</label>
            <input id="code" type="text" name="code" value="{{ old('code', $course->code) }}">
        </div>

        <div class="field">
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="4">{{ old('description', $course->description) }}</textarea>
        </div>

        <button type="submit">Update Course</button>
    </form>
@endsection
