@extends('layouts.app')

@section('title', 'Students')

@section('content')
    <div class="space-y-6">
        <header class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-gray-900 sm:text-3xl">Students</h1>
                <p class="mt-2 text-sm text-gray-600">Search and manage student profiles.</p>
            </div>
            <a href="{{ route('students.create') }}" class="inline-flex w-full items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-blue-700 sm:w-auto">
                Add Student
            </a>
        </header>

        <section class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-5">
            <div class="max-w-xl space-y-1.5">
                <label for="student-search" class="block text-sm font-medium text-gray-700">Search Students</label>
                <input
                    type="search"
                    id="student-search"
                    maxlength="255"
                    placeholder="Search students..."
                    class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-sm placeholder:text-gray-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 focus:outline-none"
                >
            </div>
            <p id="student-load-error" class="mt-3 text-sm text-red-600" role="alert" hidden></p>
        </section>

        <div class="overflow-x-auto rounded-lg border border-gray-200 bg-white shadow-sm">
            <table class="w-full min-w-[680px] border-collapse text-left text-sm">
                <thead class="bg-gray-50 text-xs font-semibold uppercase tracking-wide text-gray-500">
                    <tr>
                        <th class="whitespace-nowrap px-4 py-3">ID</th>
                        <th class="whitespace-nowrap px-4 py-3">Name</th>
                        <th class="whitespace-nowrap px-4 py-3">Email</th>
                        <th class="whitespace-nowrap px-4 py-3">Phone</th>
                        <th class="whitespace-nowrap px-4 py-3">Actions</th>
                    </tr>
                </thead>
                <tbody id="student-table-body" class="divide-y divide-gray-200">
                    {{-- Students will be loaded using Fetch API. --}}
                </tbody>
            </table>
        </div>

        <div id="student-pagination" class="flex flex-wrap items-center justify-center gap-3">
            <button type="button" id="student-previous" disabled class="rounded-md border border-gray-300 bg-white px-3 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-50">Previous</button>
            <span id="student-page" class="text-sm font-medium text-gray-600">Page 1</span>
            <button type="button" id="student-next" disabled class="rounded-md border border-gray-300 bg-white px-3 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-50">Next</button>
        </div>
    </div>

    <script>
        const studentSearchUrl = {{ \Illuminate\Support\Js::from(route('students.search')) }};
        const studentShowUrlTemplate = {{ \Illuminate\Support\Js::from(route('students.show', ['student' => '__STUDENT_ID__'])) }};
        const studentEditUrlTemplate = {{ \Illuminate\Support\Js::from(route('students.edit', ['student' => '__STUDENT_ID__'])) }};
        const studentDeleteUrlTemplate = {{ \Illuminate\Support\Js::from(route('students.destroy', ['student' => '__STUDENT_ID__'])) }};
        const studentSearchInput = document.querySelector('#student-search');
        const studentTableBody = document.querySelector('#student-table-body');
        const studentLoadError = document.querySelector('#student-load-error');
        let currentStudentPage = 1;
        let nextStudentPageUrl = null;
        let previousStudentPageUrl = null;
        let studentController = null;
        let studentSearchTimeout = null;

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

        function renderStudents(students) {
            if (students.length === 0) {
                return '<tr><td colspan="5" class="px-4 py-8 text-center text-sm text-gray-500">No students found.</td></tr>';
            }

            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';

            return students.map((student) => {
                const studentId = encodeURIComponent(student.id);
                const showUrl = studentShowUrlTemplate.replace('__STUDENT_ID__', studentId);
                const editUrl = studentEditUrlTemplate.replace('__STUDENT_ID__', studentId);
                const deleteUrl = studentDeleteUrlTemplate.replace('__STUDENT_ID__', studentId);

                return `
                    <tr class="transition-colors hover:bg-gray-50">
                        <td class="whitespace-nowrap px-4 py-3 text-gray-600">${escapeHtml(student.id)}</td>
                        <td class="whitespace-nowrap px-4 py-3 font-medium text-gray-900">${escapeHtml(student.name)}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-gray-700">${escapeHtml(student.email)}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-gray-700">${escapeHtml(student.phone)}</td>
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
            }).join('');
        }

        function updateStudentPagination(data) {
            currentStudentPage = data.current_page;
            nextStudentPageUrl = data.next_page_url;
            previousStudentPageUrl = data.prev_page_url;
            document.querySelector('#student-previous').disabled = previousStudentPageUrl === null;
            document.querySelector('#student-next').disabled = nextStudentPageUrl === null;
            document.querySelector('#student-page').textContent = `Page ${currentStudentPage}`;
        }

        function studentPageUrl(page) {
            const query = new URLSearchParams({ page: String(page) });
            const search = studentSearchInput.value.trim();

            if (search !== '') {
                query.set('search', search);
            }

            return `${studentSearchUrl}?${query.toString()}`;
        }

        async function loadStudents(url) {
            if (studentController !== null) {
                studentController.abort();
            }

            const controller = new AbortController();
            studentController = controller;

            try {
                const response = await fetch(url, {
                    headers: { Accept: 'application/json' },
                    signal: controller.signal
                });

                if (!response.ok) {
                    throw new Error(`Student search failed with status ${response.status}.`);
                }

                const data = await response.json();

                if (studentController !== controller) {
                    return;
                }

                studentTableBody.innerHTML = renderStudents(data.data);
                updateStudentPagination(data);
                studentLoadError.hidden = true;
                studentLoadError.textContent = '';
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                studentLoadError.textContent = 'Students could not be loaded. Please try again.';
                studentLoadError.hidden = false;
            } finally {
                if (studentController === controller) {
                    studentController = null;
                }
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            loadStudents(studentPageUrl(1));
        });

        document.querySelector('#student-next').addEventListener('click', function () {
            if (nextStudentPageUrl !== null) {
                loadStudents(nextStudentPageUrl);
            }
        });

        document.querySelector('#student-previous').addEventListener('click', function () {
            if (previousStudentPageUrl !== null) {
                loadStudents(previousStudentPageUrl);
            }
        });

        studentSearchInput.addEventListener('input', function () {
            clearTimeout(studentSearchTimeout);

            if (studentController !== null) {
                studentController.abort();
                studentController = null;
            }

            nextStudentPageUrl = null;
            previousStudentPageUrl = null;
            document.querySelector('#student-previous').disabled = true;
            document.querySelector('#student-next').disabled = true;
            studentSearchTimeout = setTimeout(() => loadStudents(studentPageUrl(1)), 300);
        });
    </script>
@endsection
