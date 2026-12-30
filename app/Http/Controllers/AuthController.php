<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    // Paparkan halaman login
    public function showLogin()
    {
        return view('auth.login');
    }

    // Proses login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            // A student who pressed "Book" before logging in goes straight on to that booking form
            $intended = (string) $request->session()->get('url.intended', '');

            if (Auth::user()->role !== 'admin' && Str::is(url('facilities/*/book'), $intended)) {
                return redirect()->intended(route('facilities.walk-in'));
            }

            // Everyone else starts at the top of Explore
            $request->session()->forget('url.intended');

            return redirect()->route('facilities.walk-in');
        }

        return back()->withErrors([
            'email' => 'Email atau kata laluan tidak sah.',
        ])->onlyInput('email');
    }

    // Paparkan halaman register
    public function showRegister()
    {
        return view('auth.register');
    }

    // Proses pendaftaran akaun
    // Hanya emel pelajar UPSI dibenarkan mendaftar
    public function register(Request $request)
    {
        $request->merge([
            'email' => strtolower(trim((string) $request->input('email'))),
        ]);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|ends_with:@siswa.upsi.edu.my|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'email.ends_with' => 'Please use your UPSI student email (ending with @siswa.upsi.edu.my).',
            'email.unique' => 'This email is already registered. Please log in instead.',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'student',
        ]);

        return redirect()->route('login')
            ->with('success', 'Account registered successfully. Please log in.');
    }

    // Proses logout
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
