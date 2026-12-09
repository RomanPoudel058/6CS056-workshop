@extends('layouts.app')

@section('title', 'Log In')

@section('content')
    <h1>Staff Log In</h1>

    @include('partials.errors')

    <form action="{{ route('login.store') }}" method="POST">
        @csrf

        <div>
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" autocomplete="username" required>
        </div>
        <br>

        <div>
            <label for="password">Password</label>
            <input type="password" id="password" name="password" autocomplete="current-password" required>
        </div>
        <br>

        <div>
            <input type="checkbox" id="remember" name="remember" value="1">
            <label for="remember">Remember me</label>
        </div>
        <br>

        <button type="submit">Log In</button>
    </form>

    <p>Need an account? <a href="{{ route('register') }}">Register</a></p>
@endsection
