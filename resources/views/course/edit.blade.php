@extends('layouts.app')

@section('title', 'Edit Course')

@section('content')
    <div class="mx-auto max-w-2xl space-y-6">
        <header>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900 sm:text-3xl">Edit Course</h1>
            <p class="mt-2 text-sm text-gray-600">Update the course information and availability.</p>
        </header>

        @include('partials.errors')

        <section class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
            <form action="{{ route('courses.update', $course) }}" method="POST" class="space-y-5">
                @csrf
                @method('PUT')

                <x-form-input label="Name" name="name" :value="$course->name" />
                <x-form-textarea label="Description" name="description" :value="$course->description" rows="4" />
                <x-form-input label="Duration (weeks)" name="duration" type="number" min="1" :value="$course->duration" />
                <x-form-input label="Fee" name="fee" type="number" min="0" step="0.01" :value="$course->fee" />

                <x-form-select label="Difficulty" name="difficulty">
                    @foreach (['Easy', 'Medium', 'Hard'] as $level)
                        <option value="{{ $level }}" {{ old('difficulty', $course->difficulty) === $level ? 'selected' : '' }}>
                            {{ $level }}
                        </option>
                    @endforeach
                </x-form-select>

                <div class="flex items-center gap-3 rounded-md border border-gray-200 px-3 py-3">
                    <input type="hidden" name="is_active" value="0">
                    <input
                        type="checkbox"
                        id="is_active"
                        name="is_active"
                        value="1"
                        {{ old('is_active', $course->is_active) ? 'checked' : '' }}
                        class="size-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                    >
                    <label for="is_active" class="text-sm font-medium text-gray-700">Is Active</label>
                </div>

                <div class="flex flex-col-reverse gap-3 pt-2 sm:flex-row sm:justify-end">
                    <a href="{{ route('courses.index') }}" class="inline-flex w-full items-center justify-center rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50 sm:w-auto">
                        Back to Courses
                    </a>
                    <button type="submit" class="inline-flex w-full items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-blue-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 sm:w-auto">
                        Update Course
                    </button>
                </div>
            </form>
        </section>
    </div>
@endsection
