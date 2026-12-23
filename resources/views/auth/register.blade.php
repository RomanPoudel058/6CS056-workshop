@extends('layouts.app')

@section('title', 'Student Registration')

@section('content')
    <div class="mx-auto w-full max-w-md space-y-6">
        <header class="text-center">
            <h1 class="text-2xl font-bold tracking-tight text-gray-900 sm:text-3xl">Student Registration</h1>
            <p class="mt-2 text-sm text-gray-600">Create an account to get started.</p>
        </header>

        @include('partials.errors')

        <section class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
            <form action="{{ route('register.store') }}" method="POST" class="space-y-5">
                @csrf

                <x-form-input label="Name" name="name" autocomplete="name" required />
                <x-form-input label="Email" name="email" type="email" autocomplete="email" required />
                <x-form-input label="Phone" name="phone" type="text" autocomplete="tel" required />
                <x-form-textarea label="Address" name="address" rows="3" />
                <x-form-input label="Date of Birth" name="date_of_birth" type="date" />
                <x-form-input label="Password" name="password" type="password" autocomplete="new-password" required />
                <x-form-input label="Confirm Password" name="password_confirmation" type="password" autocomplete="new-password" required />

                <button type="submit" class="inline-flex w-full items-center justify-center rounded-md bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-blue-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600">
                    Register
                </button>
            </form>
        </section>

        <p class="text-center text-sm text-gray-600">
            Already registered?
            <a href="{{ route('login') }}" class="font-medium text-blue-700 underline-offset-4 hover:text-blue-800 hover:underline">Log in</a>
        </p>
    </div>
@endsection
