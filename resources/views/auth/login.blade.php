@extends('layouts.app')

@section('title', 'Log In')

@section('content')
    <div class="mx-auto w-full max-w-md space-y-6">
        <header class="text-center">
            <h1 class="text-2xl font-bold tracking-tight text-gray-900 sm:text-3xl">Staff Log In</h1>
            <p class="mt-2 text-sm text-gray-600">Sign in to manage courses and students.</p>
        </header>

        @include('partials.errors')

        <section class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
            <form action="{{ route('login.store') }}" method="POST" class="space-y-5">
                @csrf

                <x-form-input label="Email" name="email" type="email" autocomplete="username" required />
                <x-form-input label="Password" name="password" type="password" autocomplete="current-password" required />

                <div class="flex items-center gap-2">
                    <input type="checkbox" id="remember" name="remember" value="1" class="size-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                    <label for="remember" class="text-sm text-gray-700">Remember me</label>
                </div>

                <button type="submit" class="inline-flex w-full items-center justify-center rounded-md bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-blue-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600">
                    Log In
                </button>
            </form>
        </section>

        <p class="text-center text-sm text-gray-600">
            Need an account?
            <a href="{{ route('register') }}" class="font-medium text-blue-700 underline-offset-4 hover:text-blue-800 hover:underline">Register</a>
        </p>
    </div>
@endsection
