<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InternshipAttendance extends Model
{
    use HasFactory;

    // Menentukan nama tabel yang sesuai dengan migrasi
    protected $table = 'internship_attendances';

    // Kolom yang dapat diisi massal (Mass Assignable)
    protected $fillable = [
        'student_id',
        'attendance_date',
        'check_in_time',
        'check_in_location',
        'check_out_time',
        'check_out_location',
        'status',
        'notes',
    ];

    // Kolom yang harus diubah menjadi instance Carbon (DateTime)
    protected $casts = [
        'attendance_date' => 'date',
        'check_in_time' => 'datetime',
        'check_out_time' => 'datetime',
    ];

    /**
     * Definisi relasi: Absensi ini dimiliki oleh seorang Mahasiswa (Student).
     */
    public function student()
    {
        // Ganti 'User' dengan Model Mahasiswa Anda jika berbeda
        return $this->belongsTo(User::class, 'student_id');
    }
}
