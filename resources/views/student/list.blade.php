@extends('layouts.app')

@section('title', 'Students')

@section('content')
    <h1>Students</h1>

    <a href="{{ route('students.create') }}">Create Student</a>
    <br><br>

    <div class="form-group">
        <label for="student-search">Search Students</label>
        <input
            type="search"
            id="student-search"
            maxlength="255"
            placeholder="Search students..."
        >
    </div>
    <p id="student-load-error" role="alert" hidden></p>

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody id="student-table-body">
            {{-- Students will be loaded using Fetch API. --}}
        </tbody>
    </table>

    <div id="student-pagination">
        <button type="button" id="student-previous" disabled>Previous</button>
        <span id="student-page">Page 1</span>
        <button type="button" id="student-next" disabled>Next</button>
    </div>

    <script>
        const studentDataUrl = {{ \Illuminate\Support\Js::from(route('students.data')) }};
        const studentShowUrlTemplate = {{ \Illuminate\Support\Js::from(route('students.show', ['student' => '__STUDENT_ID__'])) }};
        const studentEditUrlTemplate = {{ \Illuminate\Support\Js::from(route('students.edit', ['student' => '__STUDENT_ID__'])) }};
        const studentDeleteUrlTemplate = {{ \Illuminate\Support\Js::from(route('students.destroy', ['student' => '__STUDENT_ID__'])) }};
        const studentSearchInput = document.querySelector('#student-search');
        const studentTableBody = document.querySelector('#student-table-body');
        const studentLoadError = document.querySelector('#student-load-error');
        let currentStudentPage = 1;
        let lastStudentPage = 1;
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

        function renderStudents(data) {
            if (data.students.length === 0) {
                return '<tr><td colspan="5" style="text-align: center;">No students found.</td></tr>';
            }

            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';

            return data.students.map((student) => {
                const studentId = encodeURIComponent(student.id);
                const showUrl = studentShowUrlTemplate.replace('__STUDENT_ID__', studentId);
                const editUrl = studentEditUrlTemplate.replace('__STUDENT_ID__', studentId);
                const deleteUrl = studentDeleteUrlTemplate.replace('__STUDENT_ID__', studentId);

                return `
                    <tr>
                        <td>${escapeHtml(student.id)}</td>
                        <td>${escapeHtml(student.name)}</td>
                        <td>${escapeHtml(student.email)}</td>
                        <td>${escapeHtml(student.phone)}</td>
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
            }).join('');
        }

        function updateStudentPagination(currentPage, lastPage) {
            document.querySelector('#student-previous').disabled = currentPage === 1;
            document.querySelector('#student-next').disabled = currentPage === lastPage;
            document.querySelector('#student-page').textContent = `Page ${currentPage}`;
        }

        async function loadStudents(page = 1) {
            if (studentController !== null) {
                studentController.abort();
            }

            const controller = new AbortController();
            studentController = controller;
            const query = new URLSearchParams({ page: String(page) });
            const search = studentSearchInput.value.trim();

            if (search !== '') {
                query.set('search', search);
            }

            try {
                const response = await fetch(`${studentDataUrl}?${query.toString()}`, {
                    headers: { Accept: 'application/json' },
                    signal: controller.signal
                });

                if (!response.ok) {
                    throw new Error(`Student loading failed with status ${response.status}.`);
                }

                const data = await response.json();

                if (studentController !== controller) {
                    return;
                }

                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;
                studentTableBody.innerHTML = renderStudents(data);
                updateStudentPagination(currentStudentPage, lastStudentPage);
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
            loadStudents(1);
        });

        document.querySelector('#student-next').addEventListener('click', function () {
            if (currentStudentPage < lastStudentPage) {
                loadStudents(currentStudentPage + 1);
            }
        });

        document.querySelector('#student-previous').addEventListener('click', function () {
            if (currentStudentPage > 1) {
                loadStudents(currentStudentPage - 1);
            }
        });

        studentSearchInput.addEventListener('input', function () {
            clearTimeout(studentSearchTimeout);

            if (studentController !== null) {
                studentController.abort();
                studentController = null;
            }

            studentSearchTimeout = setTimeout(() => loadStudents(1), 300);
        });
    </script>
@endsection
