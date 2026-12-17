@extends('layouts.app')

@section('content')
    <div id="course-page" data-is-admin="{{ auth()->user()->role === 'admin' ? '1' : '0' }}" class="space-y-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Courses</h1>
                <p class="mt-1 text-sm text-gray-600">Browse, search, and manage available training courses.</p>
            </div>
            <a
                href="{{ route('courses.create') }}"
                class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700 transition whitespace-nowrap"
            >
                Add Course
            </a>
        </div>

        <div class="rounded-lg border border-gray-200 bg-white p-4 sm:p-6 shadow-sm space-y-4">
            <div class="max-w-md">
                <label for="course-search" class="block mb-1.5 text-sm font-medium text-gray-700">Search Courses</label>
                <input
                    type="search"
                    id="course-search"
                    placeholder="Search by course title or code..."
                    class="block w-full rounded-md border border-gray-300 bg-white px-3.5 py-2 text-sm text-gray-900 placeholder-gray-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20"
                >
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[640px] border-collapse text-left text-sm">
                    <thead>
                        <tr class="border-b border-gray-200 bg-gray-100 text-gray-700">
                            <th class="px-4 py-3 font-semibold whitespace-nowrap">ID</th>
                            <th class="px-4 py-3 font-semibold whitespace-nowrap">Title</th>
                            <th class="px-4 py-3 font-semibold whitespace-nowrap">Code</th>
                            <th class="px-4 py-3 font-semibold">Description</th>
                            @if (auth()->user()->role === 'admin')
                                <th class="px-4 py-3 font-semibold whitespace-nowrap">Owner</th>
                            @endif
                            <th class="px-4 py-3 font-semibold whitespace-nowrap">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="course-results" class="divide-y divide-gray-200">
                        @forelse ($courses as $course)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-4 py-3 text-gray-700 whitespace-nowrap">{{ $course->id }}</td>
                                <td class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap">{{ $course->title }}</td>
                                <td class="px-4 py-3 text-gray-700 whitespace-nowrap">{{ $course->code }}</td>
                                <td class="px-4 py-3 text-gray-600">{{ $course->description }}</td>
                                @if (auth()->user()->role === 'admin')
                                    <td class="px-4 py-3 text-gray-700 whitespace-nowrap">{{ $course->user?->name ?? 'N/A' }}</td>
                                @endif
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <div class="flex items-center gap-2">
                                        <a
                                            href="{{ route('courses.show', $course) }}"
                                            class="rounded-md border border-gray-300 bg-white px-2.5 py-1 text-xs font-medium text-gray-700 hover:bg-gray-100 transition"
                                        >
                                            View
                                        </a>
                                        <a
                                            href="{{ route('courses.edit', $course) }}"
                                            class="rounded-md border border-blue-200 bg-blue-50 px-2.5 py-1 text-xs font-medium text-blue-700 hover:bg-blue-100 transition"
                                        >
                                            Edit
                                        </a>
                                        <form action="{{ route('courses.destroy', $course) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this record?')">
                                            @csrf
                                            @method('DELETE')
                                            <button
                                                type="submit"
                                                class="rounded-md bg-red-600 px-2.5 py-1 text-xs font-medium text-white hover:bg-red-700 transition cursor-pointer"
                                            >
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ auth()->user()->role === 'admin' ? 6 : 5 }}" class="px-4 py-6 text-center text-gray-500">
                                    No courses found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');
        const isAdmin = document.querySelector('#course-page')?.dataset.isAdmin === '1';
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

        let searchTimeout = null;
        let courseController = null;

        function escapeHtml(value) {
            return String(value ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        }

        function buildTableRow(course) {
            const ownerCell = isAdmin
                ? `<td class="px-4 py-3 text-gray-700 whitespace-nowrap">${escapeHtml(course.user?.name ?? 'N/A')}</td>`
                : '';

            return `
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-4 py-3 text-gray-700 whitespace-nowrap">${escapeHtml(course.id)}</td>
                    <td class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap">${escapeHtml(course.title)}</td>
                    <td class="px-4 py-3 text-gray-700 whitespace-nowrap">${escapeHtml(course.code ?? '')}</td>
                    <td class="px-4 py-3 text-gray-600">${escapeHtml(course.description ?? '')}</td>
                    ${ownerCell}
                    <td class="px-4 py-3 whitespace-nowrap">
                        <div class="flex items-center gap-2">
                            <a href="/courses/${escapeHtml(course.id)}" class="rounded-md border border-gray-300 bg-white px-2.5 py-1 text-xs font-medium text-gray-700 hover:bg-gray-100 transition">View</a>
                            <a href="/courses/${escapeHtml(course.id)}/edit" class="rounded-md border border-blue-200 bg-blue-50 px-2.5 py-1 text-xs font-medium text-blue-700 hover:bg-blue-100 transition">Edit</a>
                            <form action="/courses/${escapeHtml(course.id)}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this record?')">
                                <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}" autocomplete="off">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="rounded-md bg-red-600 px-2.5 py-1 text-xs font-medium text-white hover:bg-red-700 transition cursor-pointer">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            `;
        }

        async function searchCourses(search) {
            if (courseController) {
                courseController.abort();
            }
            courseController = new AbortController();

            const params = new URLSearchParams();
            if (search.trim() !== '') {
                params.set('search', search.trim());
            }

            const url = `/courses/search${params.toString() ? '?' + params.toString() : ''}`;
            const colspan = isAdmin ? 6 : 5;

            try {
                const response = await fetch(url, {
                    signal: courseController.signal,
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                });

                if (!response.ok) {
                    throw new Error(`HTTP error ${response.status}`);
                }

                const data = await response.json();
                const courses = data.courses || [];

                if (courses.length === 0) {
                    courseResults.innerHTML = `<tr><td colspan="${colspan}" class="px-4 py-6 text-center text-gray-500">No courses found.</td></tr>`;
                    return;
                }

                courseResults.innerHTML = courses.map(buildTableRow).join('');
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }
                courseResults.innerHTML = `<tr><td colspan="${colspan}" class="px-4 py-6 text-center text-red-600">Failed to load courses. Please try again.</td></tr>`;
            }
        }

        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimeout);
            const value = this.value;
            searchTimeout = setTimeout(() => {
                searchCourses(value);
            }, 300);
        });
    </script>
@endsection