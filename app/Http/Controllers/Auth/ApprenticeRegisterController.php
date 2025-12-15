<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User; // Pastikan Model yang digunakan adalah User
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule; // Untuk validasi unik

class ApprenticeRegisterController extends Controller
{
    /**
     * Menampilkan form pendaftaran siswa/magang.
     * * @return \Illuminate\View\View
     */
    public function showRegistrationForm()
    {
        // View yang dipanggil harus ada di resources/views/auth/register.blade.php
        return view('auth.register');
    }

    /**
     * Memproses data pendaftaran siswa/magang.
     * * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function register(Request $request)
    {
        // 1. VALIDASI DATA
        $request->validate([
            'name' => 'required|string|max:255',
            'student_id' => [
                'required',
                'string',
                'max:30', // Sesuaikan panjang maksimal ID Siswa/NIM
                Rule::unique('users', 'student_id'), // Memastikan student_id unik di tabel 'users'
            ],
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed', // 'confirmed' mencari input password_confirmation
        ], [
            // Pesan error kustom (Opsional)
            'student_id.unique' => 'NIM / ID Siswa ini sudah terdaftar. Silakan hubungi admin jika ada masalah.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        // 2. MEMBUAT PENGGUNA BARU
        $user = User::create([
            'name' => $request->name,
            'student_id' => $request->student_id,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'student', // Tetapkan role default agar bukan admin
        ]);

        // 3. (OPSIONAL) LANGSUNG LOGIN
        // Setelah berhasil mendaftar, pengguna langsung masuk (logged in)
        auth()->login($user);

        // 4. REDIRECT KE DASHBOARD
        return redirect()->route('welcome')->with('success', 'Pendaftaran berhasil! Akun Anda telah dibuat.');
    }
}