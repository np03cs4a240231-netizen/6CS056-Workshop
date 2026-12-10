@extends('layouts.app')

@section('content')
    <div id="course-page" data-is-admin="{{ auth()->user()->role === 'admin' ? '1' : '0' }}">
        <h1>Courses</h1>
        <p><a href="{{ route('courses.create') }}">Create Course</a></p>

        <div class="field">
            <label for="course-search">Search Courses</label>
            <input
                type="search"
                id="course-search"
                placeholder="Search by course title or code..."
            >
        </div>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Code</th>
                    <th>Description</th>
                    @if (auth()->user()->role === 'admin')
                        <th>Owner</th>
                    @endif
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="course-results">
                @forelse ($courses as $course)
                    <tr>
                        <td>{{ $course->id }}</td>
                        <td>{{ $course->title }}</td>
                        <td>{{ $course->code }}</td>
                        <td>{{ $course->description }}</td>
                        @if (auth()->user()->role === 'admin')
                            <td>{{ $course->user?->name ?? 'N/A' }}</td>
                        @endif
                        <td class="actions">
                            <a href="{{ route('courses.show', $course) }}">View</a>
                            <a href="{{ route('courses.edit', $course) }}">Edit</a>
                            <form action="{{ route('courses.destroy', $course) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this record?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ auth()->user()->role === 'admin' ? 6 : 5 }}">No courses found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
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
                ? `<td>${escapeHtml(course.user?.name ?? 'N/A')}</td>`
                : '';

            return `
                <tr>
                    <td>${escapeHtml(course.id)}</td>
                    <td>${escapeHtml(course.title)}</td>
                    <td>${escapeHtml(course.code ?? '')}</td>
                    <td>${escapeHtml(course.description ?? '')}</td>
                    ${ownerCell}
                    <td class="actions">
                        <a href="/courses/${escapeHtml(course.id)}">View</a>
                        <a href="/courses/${escapeHtml(course.id)}/edit">Edit</a>
                        <form action="/courses/${escapeHtml(course.id)}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this record?')">
                            <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}" autocomplete="off">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit">Delete</button>
                        </form>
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
                    courseResults.innerHTML = `<tr><td colspan="${colspan}">No courses found.</td></tr>`;
                    return;
                }

                courseResults.innerHTML = courses.map(buildTableRow).join('');
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }
                courseResults.innerHTML = `<tr><td colspan="${colspan}">Failed to load courses. Please try again.</td></tr>`;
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