@extends('layouts.app')

@section('title', 'Student Details')

@section('content')
    <div class="space-y-6">
        <header>
            <p class="text-sm font-medium text-blue-700">Student directory</p>
            <h1 class="mt-1 text-2xl font-bold tracking-tight text-gray-900 sm:text-3xl">Student Details</h1>
        </header>

        <section class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
            <dl class="grid grid-cols-1 gap-5 md:grid-cols-2">
                <div>
                    <dt class="text-sm font-medium text-gray-500">ID</dt>
                    <dd class="mt-1 text-base font-semibold text-gray-900">{{ $student->id }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Name</dt>
                    <dd class="mt-1 text-base font-semibold text-gray-900">{{ $student->name }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Email</dt>
                    <dd class="mt-1 break-all text-base font-semibold text-gray-900">{{ $student->email }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Phone</dt>
                    <dd class="mt-1 text-base font-semibold text-gray-900">{{ $student->phone }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Address</dt>
                    <dd class="mt-1 whitespace-pre-wrap break-words text-sm leading-6 text-gray-900">{{ $student->address ?? 'N/A' }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Date of Birth</dt>
                    <dd class="mt-1 text-base font-semibold text-gray-900">{{ $student->date_of_birth?->format('d M Y') ?? 'N/A' }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Age</dt>
                    <dd class="mt-1 text-base font-semibold text-gray-900">{{ $student->age ?? 'Not available' }}</dd>
                </div>
            </dl>
        </section>

        <div class="flex flex-col gap-3 sm:flex-row">
            <a href="{{ route('students.edit', $student) }}" class="inline-flex w-full items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-blue-700 sm:w-auto">
                Edit Student
            </a>
            <a href="{{ route('students.index') }}" class="inline-flex w-full items-center justify-center rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50 sm:w-auto">
                Back to Students
            </a>
        </div>
    </div>
@endsection
