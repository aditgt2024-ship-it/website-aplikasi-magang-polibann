<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi.
     * Metode 'up' digunakan untuk membuat atau memodifikasi tabel.
     */
    public function up(): void
    {
        Schema::create('internship_attendances', function (Blueprint $table) {
            // Kolom Utama
            $table->id();

            // Kunci Asing ke tabel mahasiswa (Asumsi: students atau users)
            // Ganti 'students' jika tabel user Anda bernama 'users'
            $table->foreignId('student_id')
                ->constrained('students')
                ->onDelete('cascade');

            // Data Waktu Absensi
            $table->date('attendance_date'); // Tanggal absensi dilakukan

            // Kolom Absensi Datang
            $table->dateTime('check_in_time')->nullable();
            $table->string('check_in_location')->nullable(); // Untuk menyimpan koordinat atau keterangan lokasi

            // Kolom Absensi Pulang
            $table->dateTime('check_out_time')->nullable();
            $table->string('check_out_location')->nullable();

            // Status dan Keterangan
            $table->string('status', 50)->default('Hadir'); // Status: Hadir, Izin, Sakit, Terlambat
            $table->text('notes')->nullable(); // Catatan tambahan

            // Timestamp Standar Laravel
            $table->timestamps();

            // Indeks Unik: Mencegah satu mahasiswa memiliki lebih dari satu record absensi (Datang) per hari.
            $table->unique(['student_id', 'attendance_date']);
        });
    }

    /**
     * Balikkan migrasi.
     * Metode 'down' digunakan untuk menghapus tabel jika migrasi dibatalkan (rollback).
     */
    public function down(): void
    {
        Schema::dropIfExists('internship_attendances');
    }
};
