@extends('layouts.app')

@section('title', 'Create Student')

@section('content')
    <div class="mx-auto max-w-2xl space-y-6">
        <header>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900 sm:text-3xl">Create Student</h1>
            <p class="mt-2 text-sm text-gray-600">Add a student and their contact information.</p>
        </header>

        @include('partials.errors')

        <section class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
            <form action="{{ route('students.store') }}" method="POST" class="space-y-5">
                @csrf

                <x-form-input label="Name" name="name" />
                <x-form-input label="Email" name="email" type="email" />
                <x-form-input label="Phone" name="phone" type="text" />
                <x-form-textarea label="Address" name="address" rows="3" />
                <x-form-input label="Date of Birth" name="date_of_birth" type="date" />

                <div class="flex flex-col-reverse gap-3 pt-2 sm:flex-row sm:justify-end">
                    <a href="{{ route('students.index') }}" class="inline-flex w-full items-center justify-center rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50 sm:w-auto">
                        Back to Students
                    </a>
                    <button type="submit" class="inline-flex w-full items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-blue-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 sm:w-auto">
                        Create Student
                    </button>
                </div>
            </form>
        </section>
    </div>
@endsection
