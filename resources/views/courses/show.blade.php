@extends('layouts.app')

@section('title', $course->name)

@section('content')
    <section class="space-y-6">
        <div>
            <p class="text-sm font-medium text-blue-700">Course details</p>
            <h1 class="mt-1 text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">{{ $course->name }}</h1>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
            <dl class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500">Description</dt>
                    <dd class="mt-1.5 whitespace-pre-line text-sm leading-6 text-gray-900">{{ $course->description }}</dd>
                </div>

                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500">Duration</dt>
                    <dd class="mt-1.5 text-sm font-medium text-gray-900">{{ $course->duration }} weeks</dd>
                </div>

                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500">Fee</dt>
                    <dd class="mt-1.5 text-sm font-medium text-gray-900">{{ number_format($course->fee, 2) }}</dd>
                </div>

                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500">Difficulty</dt>
                    <dd class="mt-1.5 text-sm font-medium text-gray-900">{{ $course->difficulty }}</dd>
                </div>

                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500">Status</dt>
                    <dd class="mt-1.5 text-sm font-medium text-gray-900">{{ $course->is_active ? 'Active' : 'Inactive' }}</dd>
                </div>

                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500">Created</dt>
                    <dd class="mt-1.5 text-sm text-gray-900">{{ $course->created_at }}</dd>
                </div>

                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500">Updated</dt>
                    <dd class="mt-1.5 text-sm text-gray-900">{{ $course->updated_at }}</dd>
                </div>
            </dl>
        </div>

        <div class="flex flex-col gap-3 sm:flex-row">
            <a href="{{ route('courses.edit', $course) }}"
                class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                Edit
            </a>
            <a href="{{ route('courses.index') }}"
                class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 transition hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                Back
            </a>
        </div>
    </section>
@endsection
