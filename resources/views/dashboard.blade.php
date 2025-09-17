@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <h2>Welcome, {{ Auth::user()->name }}</h2>

    <div class="card">
    <div class="profile-icon">
        <i class="fas fa-user-circle"></i>
    </div>
    <h3>Profile Details</h3>
    <p><strong>Name:</strong> {{ Auth::user()->name }}</p>
    <p><strong>Email:</strong> {{ Auth::user()->email }}</p>
</div>


    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="btn btn-primary" style="margin-top:1rem;">Logout</button>
    </form>
@endsection
