<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PengumumanController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\Auth\ApprenticeRegisterController;
// PASTIKAN SEMUA FILE CONTROLLER DI ATAS SUDAH ADA DI direktori App\Http\Controllers\Auth\

// =================================================================
// 1. LANDING PAGE & UMUM (Tidak butuh Login)
// =================================================================
Route::get('/', fn() => view('welcome'))->name('welcome');

// PENGUMUMAN (Index dan Show dapat dilihat oleh tamu)
Route::resource('pengumuman', PengumumanController::class)->only(['index', 'show']);


// =================================================================
// 2. AUTHENTIKASI (Login & Register Umum/Siswa)
// =================================================================
// Login
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post');

// Register
Route::get('/register', [ApprenticeRegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [ApprenticeRegisterController::class, 'register'])->name('register.post');


// =================================================================
// 3. RUTE YANG DILINDUNGI (MEMBUTUHKAN LOGIN SISWA/USER)
// =================================================================
Route::middleware('auth')->group(function () {

    // --- LOGOUT ---
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    // --- PROFIL SISWA ---
    Route::prefix('student')->group(function () {
        Route::get('/profile', [StudentController::class, 'showProfile'])->name('student.profile');
        Route::put('/profile/update', [StudentController::class, 'updateProfile'])->name('student.profile.update');
    });

    // --- ABSENSI SISWA ---
    Route::get('/absensi/datang', [AbsensiController::class, 'showDatangForm'])->name('absensi.datang.form');
    Route::post('/absensi/datang', [AbsensiController::class, 'storeDatang'])->name('absensi.datang.store');

    Route::get('/absensi/pulang', [AbsensiController::class, 'showPulangForm'])->name('absensi.pulang.form');
    Route::post('/absensi/pulang', [AbsensiController::class, 'storePulang'])->name('absensi.pulang.store');

    // Daftar & Statistik
    // PERBAIKAN: Mengganti 'daftar' dengan 'daftarHadir' untuk menghindari Error "Call to undefined method"
    Route::get('/absensi/daftar', [AbsensiController::class, 'daftarHadir'])->name('absensi.daftar');

    Route::get('/absensi/grafik', [AbsensiController::class, 'grafik'])->name('absensi.grafik');
    Route::get('/absensi/export-pdf', [AbsensiController::class, 'exportPdf'])->name('absensi.exportPdf');

    // CRUD Pengumuman (Resource yang hanya boleh diakses oleh user yang login)
    // Jika admin adalah tipe user biasa, mereka akan menggunakan route ini juga.
    Route::resource('pengumuman', PengumumanController::class)->except(['index', 'show'])->names('user.pengumuman');
});


// =================================================================
// 4. ADMIN ROUTES (Membutuhkan Middleware 'admin')
// =================================================================
Route::prefix('admin')->group(function () {

    // --- A. Login/Autentikasi Admin ---
    // Jika menggunakan sistem otentikasi kustom (seperti password session manual)
    Route::get('/login', [AdminController::class, 'showPasswordForm'])->name('admin.login');
    Route::post('/login', [AdminController::class, 'checkPassword'])->name('admin.checkPassword');

    // Logout admin (Manual session forget)
    Route::post('/logout', [AdminController::class, 'logout'])->name('admin.logout'); // Ganti dengan method di AdminController

    // --- B. Admin Area yang Butuh Proteksi (auth + admin) ---
    // Pastikan middleware 'admin' sudah didefinisikan di App/Http/Kernel.php
    Route::middleware(['auth', 'admin'])->group(function () {

        // Dashboard admin
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

        // CRUD Siswa
        Route::get('/siswa/tambah', [AdminController::class, 'createStudent'])->name('admin.student.create');
        Route::post('/siswa', [AdminController::class, 'storeStudent'])->name('admin.student.store');
        Route::get('/siswa', [AdminController::class, 'indexStudent'])->name('admin.student.index');


        // CRUD Absensi (Untuk mengedit/menghapus catatan absensi)
        Route::get('/absensi/{attendance}/edit', [AdminController::class, 'editAttendance'])->name('admin.absensi.edit'); // Ganti 'edit'
        Route::put('/absensi/{attendance}', [AdminController::class, 'updateAttendance'])->name('admin.absensi.update'); // Ganti 'update'
        Route::delete('/absensi/{attendance}', [AdminController::class, 'destroyAttendance'])->name('admin.absensi.destroy'); // Ganti 'destroy'
        // Catatan: Pastikan AdminController memiliki method: editAttendance, updateAttendance, destroyAttendance

        // Resource Pengumuman (CRUD penuh di area admin)
        Route::resource('announcement', PengumumanController::class)->names('admin.pengumuman');
    });
});