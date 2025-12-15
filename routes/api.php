<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AbsensiApiController;
// Pastikan middleware auth:sanctum atau auth:api sudah di-setup sesuai kebutuhan
Route::middleware('auth:sanctum')->group(function () {
    // Mendapatkan semua data absensi beserta relasi siswa
    Route::get('/absensis', [AbsensiApiController::class, 'index']);
    // Menyimpan data absensi baru
    Route::post('/absensis', [AbsensiApiController::class, 'store']);
});