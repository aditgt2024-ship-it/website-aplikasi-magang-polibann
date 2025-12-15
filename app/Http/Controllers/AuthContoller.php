<?php

namespace App\Http\Controllers; // 👈 HARUS menggunakan 'App\Http\Controllers'

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
// ... (import lainnya)

class AuthController extends Controller // 👈 HARUS AuthController
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/dashboard');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}