@extends('layouts.app')

@section('title', 'Welcome')

@section('content')
    <div class="mx-auto flex min-h-[60vh] max-w-3xl items-center">
        <section class="w-full rounded-xl border border-gray-200 bg-white p-6 shadow-sm sm:p-10">
            <p class="text-sm font-semibold uppercase tracking-wide text-blue-700">Training Institute</p>
            <h1 class="mt-3 text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl">
                Manage courses and student records in one place.
            </h1>
            <p class="mt-4 max-w-2xl text-base leading-7 text-gray-600">
                Use the training catalogue and student directory to keep your institute’s information organized.
            </p>

            <div class="mt-7 flex flex-col gap-3 sm:flex-row">
                @auth
                    <a href="{{ route('courses.index') }}" class="inline-flex w-full items-center justify-center rounded-md bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-blue-700 sm:w-auto">
                        View Courses
                    </a>
                    <a href="{{ route('students.index') }}" class="inline-flex w-full items-center justify-center rounded-md border border-gray-300 px-4 py-2.5 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50 sm:w-auto">
                        Manage Students
                    </a>
                @endauth

                @guest
                    <a href="{{ route('login') }}" class="inline-flex w-full items-center justify-center rounded-md bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-blue-700 sm:w-auto">
                        Staff Log In
                    </a>
                    <a href="{{ route('register') }}" class="inline-flex w-full items-center justify-center rounded-md border border-gray-300 px-4 py-2.5 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50 sm:w-auto">
                        Student Registration
                    </a>
                @endguest
            </div>
        </section>
    </div>
@endsection
