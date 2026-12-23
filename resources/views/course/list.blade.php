@extends('layouts.app')

@section('title', 'Courses')

@section('content')
    <div class="space-y-6">
        <header class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-gray-900 sm:text-3xl">Courses</h1>
                <p class="mt-2 text-sm text-gray-600">Browse and manage the training courses.</p>
            </div>
            <a href="{{ route('courses.create') }}" class="inline-flex w-full items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-blue-700 sm:w-auto">
                Add Course
            </a>
        </header>

        <section class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-5">
            <div class="max-w-xl space-y-1.5">
                <label for="course-search" class="block text-sm font-medium text-gray-700">Search Courses</label>
                <input
                    type="search"
                    id="course-search"
                    maxlength="255"
                    placeholder="Search by course name..."
                    class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-sm placeholder:text-gray-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 focus:outline-none"
                >
            </div>
            <p id="course-search-error" class="mt-3 text-sm text-red-600" role="alert" hidden></p>
        </section>

        <div class="overflow-x-auto rounded-lg border border-gray-200 bg-white shadow-sm">
            <table class="w-full min-w-[760px] border-collapse text-left text-sm">
                <thead class="bg-gray-50 text-xs font-semibold uppercase tracking-wide text-gray-500">
                    <tr>
                        <th class="whitespace-nowrap px-4 py-3">ID</th>
                        <th class="whitespace-nowrap px-4 py-3">Name</th>
                        <th class="whitespace-nowrap px-4 py-3">Duration</th>
                        <th class="whitespace-nowrap px-4 py-3">Fee</th>
                        <th class="whitespace-nowrap px-4 py-3">Difficulty</th>
                        <th class="whitespace-nowrap px-4 py-3">Active</th>
                        <th class="whitespace-nowrap px-4 py-3">Actions</th>
                    </tr>
                </thead>
                <tbody id="course-results" class="divide-y divide-gray-200">
                    @forelse ($courses as $course)
                        <tr class="transition-colors hover:bg-gray-50">
                            <td class="whitespace-nowrap px-4 py-3 text-gray-600">{{ $course->id }}</td>
                            <td class="whitespace-nowrap px-4 py-3 font-medium text-gray-900">{{ $course->name }}</td>
                            <td class="whitespace-nowrap px-4 py-3 text-gray-700">{{ $course->duration }} weeks</td>
                            <td class="whitespace-nowrap px-4 py-3 text-gray-700">${{ number_format($course->fee, 2) }}</td>
                            <td class="whitespace-nowrap px-4 py-3 text-gray-700">{{ $course->difficulty }}</td>
                            <td class="whitespace-nowrap px-4 py-3 text-gray-700">{{ $course->is_active ? 'Yes' : 'No' }}</td>
                            <td class="whitespace-nowrap px-4 py-3">
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('courses.show', $course) }}" class="rounded px-2 py-1 font-medium text-blue-700 hover:bg-blue-50">View</a>
                                    <a href="{{ route('courses.edit', $course) }}" class="rounded px-2 py-1 font-medium text-gray-700 hover:bg-gray-100">Edit</a>

                                    <form action="{{ route('courses.destroy', $course) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded px-2 py-1 font-medium text-red-700 hover:bg-red-50">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-sm text-gray-500">No courses found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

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
                <tr class="transition-colors hover:bg-gray-50">
                    <td class="whitespace-nowrap px-4 py-3 text-gray-600">${escapeHtml(course.id)}</td>
                    <td class="whitespace-nowrap px-4 py-3 font-medium text-gray-900">${escapeHtml(course.name)}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-gray-700">${escapeHtml(course.duration)} weeks</td>
                    <td class="whitespace-nowrap px-4 py-3 text-gray-700">$${Number(course.fee).toFixed(2)}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-gray-700">${escapeHtml(course.difficulty)}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-gray-700">${course.is_active ? 'Yes' : 'No'}</td>
                    <td class="whitespace-nowrap px-4 py-3">
                        <div class="flex items-center gap-2">
                        <a class="rounded px-2 py-1 font-medium text-blue-700 hover:bg-blue-50" href="${escapeHtml(showUrl)}">View</a>
                        <a class="rounded px-2 py-1 font-medium text-gray-700 hover:bg-gray-100" href="${escapeHtml(editUrl)}">Edit</a>
                        <form class="inline" action="${escapeHtml(deleteUrl)}" method="POST" onsubmit="return confirm('Are you sure you want to delete this record?')">
                            <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}" autocomplete="off">
                            <input type="hidden" name="_method" value="DELETE">
                            <button class="rounded px-2 py-1 font-medium text-red-700 hover:bg-red-50" type="submit">Delete</button>
                        </form>
                        </div>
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
                    : '<tr><td colspan="7" class="px-4 py-8 text-center text-sm text-gray-500">No courses found.</td></tr>';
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
