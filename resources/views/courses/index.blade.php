@extends('layouts.app')

@section('content')
    <h1>Courses</h1>
    <p><a href="{{ route('courses.create') }}">Create Course</a></p>

    <table>
        <thead>
            <tr>
                <th>Title</th>
                <th>Code</th>
                <th>Description</th>
                @if (auth()->user()->role === 'admin')
                    <th>Owner</th>
                @endif
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($courses as $course)
                <tr>
                    <td>{{ $course->title }}</td>
                    <td>{{ $course->code }}</td>
                    <td>{{ $course->description }}</td>
                    @if (auth()->user()->role === 'admin')
                        <td>{{ $course->user?->name ?? 'N/A' }}</td>
                    @endif
                    <td class="actions">
                        <a href="{{ route('courses.show', $course) }}">View</a>
                        <a href="{{ route('courses.edit', $course) }}">Edit</a>
                        <form action="{{ route('courses.destroy', $course) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="{{ auth()->user()->role === 'admin' ? 5 : 4 }}">No courses found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection