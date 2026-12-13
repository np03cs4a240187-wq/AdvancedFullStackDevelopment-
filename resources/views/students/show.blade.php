@extends('layouts.app')

@section('title', $student->name)

@section('content')
    <section class="space-y-6">
        <div>
            <p class="text-sm font-medium text-blue-700">Student details</p>
            <h1 class="mt-1 text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">{{ $student->name }}</h1>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
            <dl class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500">Email</dt>
                    <dd class="mt-1.5 break-words text-sm font-medium text-gray-900">{{ $student->email }}</dd>
                </div>

                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500">Phone</dt>
                    <dd class="mt-1.5 text-sm font-medium text-gray-900">{{ $student->phone }}</dd>
                </div>

                <div class="sm:col-span-2">
                    <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500">Address</dt>
                    <dd class="mt-1.5 whitespace-pre-line text-sm leading-6 text-gray-900">{{ $student->address }}</dd>
                </div>

                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500">Date of birth</dt>
                    <dd class="mt-1.5 text-sm font-medium text-gray-900">{{ $student->date_of_birth->format('d M Y') }}</dd>
                </div>

                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500">Created</dt>
                    <dd class="mt-1.5 text-sm text-gray-900">{{ $student->created_at }}</dd>
                </div>

                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500">Updated</dt>
                    <dd class="mt-1.5 text-sm text-gray-900">{{ $student->updated_at }}</dd>
                </div>
            </dl>
        </div>

        <div class="flex flex-col gap-3 sm:flex-row">
            <a href="{{ route('students.edit', $student) }}"
                class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                Edit
            </a>
            <a href="{{ route('students.index') }}"
                class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 transition hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                Back
            </a>
        </div>
    </section>
@endsection
