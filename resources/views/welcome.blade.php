@extends('layouts.app')

@section('title', 'Welcome')

@section('content')
    <h1>Welcome to Rishabh's Tech World</h1>
    <a href="{{ route('register') }}">
        <button class="btn btn-primary">Register</button>
    </a>
    <a href="{{ route('login') }}">
        <button class="btn btn-primary">Login</button>
    </a>
@endsection
