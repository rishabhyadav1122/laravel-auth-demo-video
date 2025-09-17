@extends('layouts.app')

@section('title', 'Register')

@section('content')
    <h2>Create Your Account</h2>
    <form method="POST" action="{{ route('register') }}">
        @csrf
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email Address" required>
        <input type="password" name="password" placeholder="Password" required>
        <input type="password" name="password_confirmation" placeholder="Confirm Password" required>
        <button type="submit" class="btn btn-primary">Register</button>
    </form>

    <!-- <button class="btn btn-google"><a class="a-color" href="{{ route('google.redirect') }}" >Sign in with Google</a></button> -->
    <a href="{{ route('google.redirect') }}" class="a-color"><button class="btn btn-google">Sign in with Google</button></a>
    <p style="text-align:center; margin-top:1rem;">
        Already have an account? <a href="{{ route('login') }}">Login</a>
    </p>
@endsection
