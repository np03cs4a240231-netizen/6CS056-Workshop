@extends('layouts.app')

@section('content')
    <div class="w-full max-w-3xl mx-auto space-y-6">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <h1 class="text-2xl font-bold text-gray-900">Course Details</h1>
            <div class="flex flex-wrap gap-2">
                <a
                    href="{{ route('courses.edit', $course) }}"
                    class="rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700 transition"
                >
                    Edit
                </a>
                <a
                    href="{{ route('courses.index') }}"
                    class="rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50 transition"
                >
                    Back
                </a>
            </div>
        </div>

        <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
            <dl class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <dt class="text-sm font-medium text-gray-500">Title</dt>
                    <dd class="mt-1 text-base font-semibold text-gray-900">{{ $course->title }}</dd>
                </div>

                <div>
                    <dt class="text-sm font-medium text-gray-500">Code</dt>
                    <dd class="mt-1 text-base font-semibold text-gray-900">{{ $course->code ?? 'N/A' }}</dd>
                </div>

                <div class="md:col-span-2">
                    <dt class="text-sm font-medium text-gray-500">Description</dt>
                    <dd class="mt-1 text-sm text-gray-800">{{ $course->description ?? 'No description provided.' }}</dd>
                </div>
            </dl>
        </div>
    </div>
@endsection
