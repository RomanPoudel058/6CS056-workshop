@extends('layouts.app')

@section('title', 'Course Details')

@section('content')
    <div class="space-y-6">
        <header>
            <p class="text-sm font-medium text-blue-700">Course catalogue</p>
            <h1 class="mt-1 text-2xl font-bold tracking-tight text-gray-900 sm:text-3xl">Course Details</h1>
        </header>

        <section class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
            <dl class="grid grid-cols-1 gap-5 md:grid-cols-2">
                <div>
                    <dt class="text-sm font-medium text-gray-500">ID</dt>
                    <dd class="mt-1 text-base font-semibold text-gray-900">{{ $course->id }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Name</dt>
                    <dd class="mt-1 text-base font-semibold text-gray-900">{{ $course->name }}</dd>
                </div>
                <div class="md:col-span-2">
                    <dt class="text-sm font-medium text-gray-500">Description</dt>
                    <dd class="mt-1 whitespace-pre-wrap break-words text-sm leading-6 text-gray-900">{{ $course->description ?? 'N/A' }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Duration</dt>
                    <dd class="mt-1 text-base font-semibold text-gray-900">{{ $course->duration }} weeks</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Fee</dt>
                    <dd class="mt-1 text-base font-semibold text-gray-900">${{ number_format($course->fee, 2) }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Difficulty</dt>
                    <dd class="mt-1 text-base font-semibold text-gray-900">{{ $course->difficulty }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Active</dt>
                    <dd class="mt-1 text-base font-semibold text-gray-900">{{ $course->is_active ? 'Yes' : 'No' }}</dd>
                </div>
            </dl>
        </section>

        <div class="flex flex-col gap-3 sm:flex-row">
            <a href="{{ route('courses.edit', $course) }}" class="inline-flex w-full items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-blue-700 sm:w-auto">
                Edit Course
            </a>
            <a href="{{ route('courses.index') }}" class="inline-flex w-full items-center justify-center rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50 sm:w-auto">
                Back to Courses
            </a>
        </div>
    </div>
@endsection
