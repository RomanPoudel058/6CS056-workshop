@extends('layouts.app')

@section('title', 'Register')

@section('content')
    <h1>Staff Registration</h1>

    @include('partials.errors')

    <form action="{{ route('register.store') }}" method="POST">
        @csrf

        <div>
            <label for="name">Name</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" autocomplete="name" required>
        </div>
        <br>

        <div>
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" autocomplete="email" required>
        </div>
        <br>

        <div>
            <label for="password">Password</label>
            <input type="password" id="password" name="password" autocomplete="new-password" required>
        </div>
        <br>

        <div>
            <label for="password_confirmation">Confirm Password</label>
            <input type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password" required>
        </div>
        <br>

        <button type="submit">Register</button>
    </form>

    <p>Already registered? <a href="{{ route('login') }}">Log in</a></p>
@endsection
