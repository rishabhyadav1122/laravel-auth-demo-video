<?php


use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return view('welcome'); // public page
})->name('welcome');

// Register
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

// Login
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

// Dashboard (protected)
Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');

// Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


// Redirect to Google
Route::get('/auth/google', [AuthController::class, 'redirectToGoogle'])->name('google.redirect');

// Callback URL
Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('google.callback');
