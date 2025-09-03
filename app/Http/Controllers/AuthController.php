<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Tampilkan halaman login
    public function showLogin()
    {
        return view('auth.login'); // pastikan file ini ada di resources/views/auth/login.blade.php
    }

    // Proses login
    public function login(Request $request)
    {
        // Validasi input
        $credentials = $request->validate([
            'username' => ['required', 'exists:users,username'], // pastikan 'username' memang ada di tabel
            'password' => ['required']
        ]);

        // Percobaan login
        if (Auth::attempt($credentials, $request->remember)) {
            $request->session()->regenerate(); // buat session baru
            return redirect()->intended('/'); // redirect ke halaman tujuan atau default
        }

        // Jika gagal login
        return back()->withErrors([
            'password' => 'password salah.',
        ])->onlyInput('password');
    }

    // Proses logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}
