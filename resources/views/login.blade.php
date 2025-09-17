@extends('layouts.app')

@section('title', 'Login')

@section('content')
    <h2>Login to Your Account</h2>
    <form method="POST" action="{{ route('login') }}">
        @csrf
        <input type="email" name="email" placeholder="Email Address" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" class="btn btn-primary">Login</button>
    </form>
    
    <a href="{{ route('google.redirect') }}" class="a-color"><button class="btn btn-google">Sign in with Google</button></a>

    <p style="text-align:center; margin-top:1rem;">
        Don't have an account? <a href="{{ route('register') }}">Register</a>
    </p>
@endsection
