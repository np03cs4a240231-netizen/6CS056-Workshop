@extends('layouts.app')

@section('content')
    <h1>Create Course</h1>

    <form action="{{ route('courses.store') }}" method="POST">
        @csrf

        <div class="field">
            <label for="title">Title</label>
            <input id="title" type="text" name="title" value="{{ old('title') }}" required>
        </div>

        <div class="field">
            <label for="code">Code</label>
            <input id="code" type="text" name="code" value="{{ old('code') }}">
        </div>

        <div class="field">
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="4">{{ old('description') }}</textarea>
        </div>

        <button type="submit">Save Course</button>
    </form>
@endsection
