@extends('layouts.app')

@section('title', 'Courses')

@section('content')
    <h1>Courses</h1>

    <a href="{{ route('courses.create') }}">Create Course</a>
    <br><br>

    <div class="form-group">
        <label for="course-search">Search Courses</label>
        <input
            type="search"
            id="course-search"
            maxlength="255"
            placeholder="Search by course name..."
        >
    </div>
    <p id="course-search-error" role="alert" hidden></p>

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Duration</th>
                <th>Fee</th>
                <th>Difficulty</th>
                <th>Active</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody id="course-results">
            @forelse($courses as $course)
                <tr>
                    <td>{{ $course->id }}</td>
                    <td>{{ $course->name }}</td>
                    <td>{{ $course->duration }} weeks</td>
                    <td>${{ number_format($course->fee, 2) }}</td>
                    <td>{{ $course->difficulty }}</td>
                    <td>{{ $course->is_active ? 'Yes' : 'No' }}</td>
                    <td>
                        <a href="{{ route('courses.show', $course) }}">View</a>
                        <a href="{{ route('courses.edit', $course) }}">Edit</a>

                        <form action="{{ route('courses.destroy', $course) }}" method="POST" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align: center;">No courses found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <script>
        const courseSearchUrl = {{ \Illuminate\Support\Js::from(route('courses.search')) }};
        const courseShowUrlTemplate = {{ \Illuminate\Support\Js::from(route('courses.show', ['course' => '__COURSE_ID__'])) }};
        const courseEditUrlTemplate = {{ \Illuminate\Support\Js::from(route('courses.edit', ['course' => '__COURSE_ID__'])) }};
        const courseDeleteUrlTemplate = {{ \Illuminate\Support\Js::from(route('courses.destroy', ['course' => '__COURSE_ID__'])) }};
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');
        const courseSearchError = document.querySelector('#course-search-error');
        let courseSearchTimeout = null;
        let courseSearchController = null;

        function escapeHtml(value) {
            const charactersToEscape = {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            };

            return String(value ?? '').replace(/[&<>"']/g, (character) => charactersToEscape[character]);
        }

        function buildTableRow(course) {
            const courseId = encodeURIComponent(course.id);
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
            const showUrl = courseShowUrlTemplate.replace('__COURSE_ID__', courseId);
            const editUrl = courseEditUrlTemplate.replace('__COURSE_ID__', courseId);
            const deleteUrl = courseDeleteUrlTemplate.replace('__COURSE_ID__', courseId);

            return `
                <tr>
                    <td>${escapeHtml(course.id)}</td>
                    <td>${escapeHtml(course.name)}</td>
                    <td>${escapeHtml(course.duration)} weeks</td>
                    <td>$${Number(course.fee).toFixed(2)}</td>
                    <td>${escapeHtml(course.difficulty)}</td>
                    <td>${course.is_active ? 'Yes' : 'No'}</td>
                    <td>
                        <a href="${escapeHtml(showUrl)}">View</a>
                        <a href="${escapeHtml(editUrl)}">Edit</a>
                        <form action="${escapeHtml(deleteUrl)}" method="POST" style="display:inline" onsubmit="return confirm('Are you sure you want to delete this record?')">
                            <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}" autocomplete="off">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            `;
        }

        async function searchCourses(search) {
            if (courseSearchController !== null) {
                courseSearchController.abort();
            }

            const controller = new AbortController();
            courseSearchController = controller;
            const query = new URLSearchParams({ search });

            try {
                const response = await fetch(`${courseSearchUrl}?${query.toString()}`, {
                    headers: { Accept: 'application/json' },
                    signal: controller.signal
                });

                if (!response.ok) {
                    throw new Error(`Course search failed with status ${response.status}.`);
                }

                const courses = await response.json();

                if (courseSearchController !== controller) {
                    return;
                }

                courseResults.innerHTML = courses.length > 0
                    ? courses.map(buildTableRow).join('')
                    : '<tr><td colspan="7" style="text-align: center;">No courses found.</td></tr>';
                courseSearchError.hidden = true;
                courseSearchError.textContent = '';
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                courseSearchError.textContent = 'Courses could not be loaded. Please try again.';
                courseSearchError.hidden = false;
            } finally {
                if (courseSearchController === controller) {
                    courseSearchController = null;
                }
            }
        }

        searchInput.addEventListener('input', function () {
            clearTimeout(courseSearchTimeout);

            if (courseSearchController !== null) {
                courseSearchController.abort();
                courseSearchController = null;
            }

            courseSearchTimeout = setTimeout(() => searchCourses(searchInput.value.trim()), 300);
        });
    </script>
@endsection
