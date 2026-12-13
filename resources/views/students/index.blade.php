@extends('layouts.app')

@section('title', 'Students')

@section('content')
    <section class="space-y-6">
        <header class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">Students</h1>
                <p class="mt-1 text-sm text-gray-600">Browse and manage student records for your institute.</p>
            </div>
            <a href="{{ route('students.create') }}"
                class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                + Add Student
            </a>
        </header>

        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
            <div class="border-b border-gray-200 p-4 sm:p-5">
                <label for="student-search" class="mb-1.5 block text-sm font-medium text-gray-700">Search students</label>
                <input type="search" id="student-search" maxlength="255"
                    class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-sm outline-none transition placeholder:text-gray-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                    placeholder="Search students...">
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[680px] divide-y divide-gray-200 text-left text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="whitespace-nowrap px-4 py-3 font-semibold text-gray-600">#</th>
                            <th class="whitespace-nowrap px-4 py-3 font-semibold text-gray-600">Name</th>
                            <th class="whitespace-nowrap px-4 py-3 font-semibold text-gray-600">Email</th>
                            <th class="whitespace-nowrap px-4 py-3 font-semibold text-gray-600">Phone</th>
                            <th class="whitespace-nowrap px-4 py-3 font-semibold text-gray-600">Date of birth</th>
                            <th class="whitespace-nowrap px-4 py-3 text-right font-semibold text-gray-600">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="student-table-body" class="divide-y divide-gray-100">
                        {{-- Students are loaded using the Fetch API --}}
                    </tbody>
                </table>
            </div>

            <div id="student-pagination" class="flex items-center justify-center gap-3 border-t border-gray-200 px-4 py-4">
                <button type="button" id="student-previous"
                    class="rounded-md border border-gray-300 bg-white px-3 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-50"
                    disabled>Previous</button>
                <span id="student-page" class="text-sm text-gray-600">Page 1</span>
                <button type="button" id="student-next"
                    class="rounded-md border border-gray-300 bg-white px-3 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-50"
                    disabled>Next</button>
            </div>
        </div>

    <script>
        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null;
        let studentSearchTimeout;

        async function loadStudents(page = 1) {
            studentController?.abort();
            studentController = new AbortController();

            const search = document.querySelector('#student-search').value.trim();
            const params = new URLSearchParams(search ? { search, page } : { page });
            const tableBody = document.querySelector('#student-table-body');

            try {
                const response = await fetch(`{{ route('students.data', [], false) }}?${params}`, {
                    headers: { Accept: 'application/json' },
                    signal: studentController.signal,
                });

                if (!response.ok) {
                    throw new Error(`Request failed with status ${response.status}`);
                }

                const data = await response.json();

                tableBody.innerHTML = renderStudents(data);
                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;
                updateStudentPagination(currentStudentPage, lastStudentPage);
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                console.error(error);
                tableBody.innerHTML = studentMessageRow('Could not load students. Please try again.');
            }
        }

        function studentMessageRow(message) {
            return `<tr><td colspan="6" class="px-4 py-8 text-center text-sm text-gray-500">${message}</td></tr>`;
        }

        function formatDate(value) {
            return new Date(value).toLocaleDateString('en-GB', {
                day: '2-digit',
                month: 'short',
                year: 'numeric',
                timeZone: 'UTC',
            });
        }

        function renderStudents(data) {
            if (data.students.length === 0) {
                return studentMessageRow('No students found.');
            }

            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            return data.students.map((student) => {
                const url = `{{ route('students.index', [], false) }}/${student.id}`;

                return `
                    <tr>
                        <td class="whitespace-nowrap px-4 py-3 text-gray-600">${student.id}</td>
                        <td class="px-4 py-3 font-medium text-gray-900">${escapeHtml(student.name)}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-gray-600">${escapeHtml(student.email)}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-gray-600">${escapeHtml(student.phone)}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-gray-600">${formatDate(student.date_of_birth)}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-right">
                            <div class="inline-flex items-center gap-2">
                            <a href="${url}" class="inline-flex rounded-md bg-gray-100 px-2.5 py-1.5 text-xs font-semibold text-gray-700 transition hover:bg-gray-200">View</a>
                            <a href="${url}/edit" class="inline-flex rounded-md bg-blue-50 px-2.5 py-1.5 text-xs font-semibold text-blue-700 transition hover:bg-blue-100">Edit</a>
                            <form action="${url}" method="POST" class="inline-flex"
                                onsubmit="return confirm('Delete this student?');">
                                <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                                <input type="hidden" name="_method" value="DELETE">
                                <button class="rounded-md bg-red-50 px-2.5 py-1.5 text-xs font-semibold text-red-700 transition hover:bg-red-100">Delete</button>
                            </form>
                            </div>
                        </td>
                    </tr>
                `;
            }).join('');
        }

        function updateStudentPagination(currentStudentPage, lastStudentPage) {
            document.querySelector('#student-previous').disabled = currentStudentPage === 1;
            document.querySelector('#student-next').disabled = currentStudentPage === lastStudentPage;
            document.querySelector('#student-page').textContent = `Page ${currentStudentPage}`;
        }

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

        document.querySelector('#student-search').addEventListener('input', function () {
            clearTimeout(studentSearchTimeout);
            studentSearchTimeout = setTimeout(() => loadStudents(1), 300);
        });

        document.addEventListener('DOMContentLoaded', function () {
            loadStudents(1);
        });
    </script>
    </section>
@endsection
