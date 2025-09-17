<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

use App\Models\User;
use Laravel\Socialite\Facades\Socialite;


class AuthController extends Controller
{
    // Show register form
    public function showRegister()
    {
        return view('register');
    }

    // Handle register form
    public function register(Request $request)
    {
        // Validate input
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed', // 'confirmed' checks confirmPassword
        ]);

        // Create user
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password), // store hashed password
        ]);

        // Log in the new user
        Auth::login($user);

        // Redirect to dashboard
        return redirect()->route('dashboard');
    }

    // Show login form
    public function showLogin()
    {
        return view('login');
    }

    // Handle login form
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        // Attempt to log in
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate(); // prevent session fixation
            return redirect()->route('dashboard');
        }

        // If login fails
        return back()->withErrors([
            'email' => 'Invalid credentials.',
        ])->onlyInput('email');
    }

    // Show dashboard (protected page)
    public function dashboard()
    {
        if (Auth::check()) {
            return view('dashboard');
        }
        return redirect()->route('login');
    }

    // Handle logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('welcome');
    }

    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        try {
            $gUser = Socialite::driver('google')->user();
        } catch (\Exception $e) {
            // handle error: redirect back with error message
                    return redirect()->route('login')->with('error', 'Something went wrong: ' . $e->getMessage());

        }

        // lookup by google_id OR email
        $user = User::where('google_id', $gUser->id)->orWhere('email', $gUser->email)->first();

        if (!$user) {
            $user = User::create([
                'name' => $gUser->name,
                'email' => $gUser->email,
                'google_id' => $gUser->id,
                'avatar' => $gUser->avatar,
                'password' => bcrypt(Str::random(16)), // or null if made nullable
            ]);
        } elseif (!$user->google_id) {
            $user->update(['google_id' => $gUser->id]);
        }

        Auth::login($user);
        session()->regenerate();

        return redirect()->route('dashboard');
    }
}
