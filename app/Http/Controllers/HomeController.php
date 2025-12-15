<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Menampilkan halaman dashboard setelah user login.
     * Biasanya ini akan mengarahkan user ke halaman absensi atau ringkasan.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Ganti 'dashboard' dengan nama view yang sesuai (misalnya: 'siswa.dashboard')
        // Untuk saat ini, kita akan membuat view stub di resources/views/dashboard.blade.php
        return view('dashboard');
    }
}
