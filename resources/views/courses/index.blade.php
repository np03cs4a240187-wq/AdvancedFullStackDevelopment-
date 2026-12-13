@extends('layouts.app')

@section('title', 'Courses')

@section('content')
    <section class="space-y-6">
        <header class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">Courses</h1>
                <p class="mt-1 text-sm text-gray-600">Browse and manage the courses offered by your institute.</p>
            </div>
            <a href="{{ route('courses.create') }}"
                class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                + Add Course
            </a>
        </header>

        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
            <div class="border-b border-gray-200 p-4 sm:p-5">
                <label for="course-search" class="mb-1.5 block text-sm font-medium text-gray-700">Search courses</label>
                <input type="search" id="course-search" maxlength="255"
                    class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-sm outline-none transition placeholder:text-gray-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                    placeholder="Search by course name...">
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[760px] divide-y divide-gray-200 text-left text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="whitespace-nowrap px-4 py-3 font-semibold text-gray-600">#</th>
                            <th class="whitespace-nowrap px-4 py-3 font-semibold text-gray-600">Name</th>
                            <th class="whitespace-nowrap px-4 py-3 font-semibold text-gray-600">Duration</th>
                            <th class="whitespace-nowrap px-4 py-3 font-semibold text-gray-600">Fee</th>
                            <th class="whitespace-nowrap px-4 py-3 font-semibold text-gray-600">Difficulty</th>
                            <th class="whitespace-nowrap px-4 py-3 font-semibold text-gray-600">Status</th>
                            <th class="whitespace-nowrap px-4 py-3 text-right font-semibold text-gray-600">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="course-results" class="divide-y divide-gray-100">
                        @forelse ($courses as $course)
                            <tr class="transition-colors hover:bg-gray-50">
                                <td class="whitespace-nowrap px-4 py-3 text-gray-600">{{ $course->id }}</td>
                                <td class="px-4 py-3 font-medium text-gray-900">{{ $course->name }}</td>
                                <td class="whitespace-nowrap px-4 py-3 text-gray-600">{{ $course->duration }} wks</td>
                                <td class="whitespace-nowrap px-4 py-3 text-gray-600">{{ number_format($course->fee, 2) }}</td>
                                <td class="whitespace-nowrap px-4 py-3 text-gray-600">{{ $course->difficulty }}</td>
                                <td class="whitespace-nowrap px-4 py-3">
                                    <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $course->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-100 text-gray-700' }}">
                                        {{ $course->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td class="whitespace-nowrap px-4 py-3 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('courses.show', $course) }}"
                                            class="inline-flex rounded-md bg-gray-100 px-2.5 py-1.5 text-xs font-semibold text-gray-700 transition hover:bg-gray-200">View</a>
                                        <a href="{{ route('courses.edit', $course) }}"
                                            class="inline-flex rounded-md bg-blue-50 px-2.5 py-1.5 text-xs font-semibold text-blue-700 transition hover:bg-blue-100">Edit</a>
                                        <form action="{{ route('courses.destroy', $course) }}" method="POST"
                                            class="inline-flex"
                                            onsubmit="return confirm('Delete this course?');">
                                            @csrf
                                            @method('DELETE')
                                            <button class="rounded-md bg-red-50 px-2.5 py-1.5 text-xs font-semibold text-red-700 transition hover:bg-red-100">Delete</button>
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

            <div id="course-pagination" class="border-t border-gray-200 px-4 py-3">
                {{ $courses->links() }}
            </div>
        </div>
    </section>

    <script>
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');
        const coursePagination = document.querySelector('#course-pagination');
        const initialCourseRows = courseResults.innerHTML;
        let searchTimeout;
        let courseController = null;

        async function searchCourses(search) {
            courseController?.abort();

            // An empty search restores the paginated list rendered by the server.
            if (search.trim() === '') {
                courseResults.innerHTML = initialCourseRows;
                coursePagination.hidden = false;
                return;
            }

            courseController = new AbortController();
            const params = new URLSearchParams({ search });

            try {
                const response = await fetch(`{{ route('courses.search', [], false) }}?${params}`, {
                    headers: { Accept: 'application/json' },
                    signal: courseController.signal,
                });

                if (!response.ok) {
                    throw new Error(`Request failed with status ${response.status}`);
                }

                const courses = await response.json();

                courseResults.innerHTML = courses.length
                    ? courses.map(buildTableRow).join('')
                    : courseMessageRow('No courses found.');
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                console.error(error);
                courseResults.innerHTML = courseMessageRow('Could not search courses. Please try again.');
            }

            coursePagination.hidden = true;
        }

        function courseMessageRow(message) {
            return `<tr><td colspan="7" class="px-4 py-8 text-center text-sm text-gray-500">${message}</td></tr>`;
        }

        function buildTableRow(course) {
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            const url = `{{ route('courses.index', [], false) }}/${course.id}`;
            const fee = Number(course.fee).toLocaleString('en-US', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2,
            });

            return `
                <tr>
                    <td class="whitespace-nowrap px-4 py-3 text-gray-600">${course.id}</td>
                    <td class="px-4 py-3 font-medium text-gray-900">${escapeHtml(course.name)}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-gray-600">${course.duration} wks</td>
                    <td class="whitespace-nowrap px-4 py-3 text-gray-600">${fee}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-gray-600">${escapeHtml(course.difficulty)}</td>
                    <td class="whitespace-nowrap px-4 py-3">
                        <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold ${course.is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-100 text-gray-700'}">
                            ${course.is_active ? 'Active' : 'Inactive'}
                        </span>
                    </td>
                    <td class="whitespace-nowrap px-4 py-3 text-right">
                        <div class="inline-flex items-center gap-2">
                        <a href="${url}" class="inline-flex rounded-md bg-gray-100 px-2.5 py-1.5 text-xs font-semibold text-gray-700 transition hover:bg-gray-200">View</a>
                        <a href="${url}/edit" class="inline-flex rounded-md bg-blue-50 px-2.5 py-1.5 text-xs font-semibold text-blue-700 transition hover:bg-blue-100">Edit</a>
                        <form action="${url}" method="POST" class="inline-flex"
                            onsubmit="return confirm('Delete this course?');">
                            <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                            <input type="hidden" name="_method" value="DELETE">
                            <button class="rounded-md bg-red-50 px-2.5 py-1.5 text-xs font-semibold text-red-700 transition hover:bg-red-100">Delete</button>
                        </form>
                        </div>
                    </td>
                </tr>
            `;
        }

        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => searchCourses(this.value), 300);
        });
    </script>
@endsection
