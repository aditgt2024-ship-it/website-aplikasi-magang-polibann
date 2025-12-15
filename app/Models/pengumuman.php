<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengumuman extends Model
{
    use HasFactory;

    // KOREKSI: Menggunakan nama tabel tunggal yang benar (sesuai Laravel convention atau migrasi yang kita buat)
    protected $table = 'pengumuman';

    protected $fillable = [
        'judul',
        'isi',
        // KOREKSI: Menggunakan nama kolom yang sesuai dengan migrasi yang disarankan
        'tanggal_publikasi',
        // Menggunakan 'aktif' yang ada di skema migrasi 
        'aktif',
        'user_id',
    ];

    // Kolom tanggal yang harus diubah ke instance Carbon
    protected $casts = [
        'tanggal_publikasi' => 'datetime',
        'aktif' => 'boolean',
    ];

    /**
     * Mendefinisikan relasi Pengumuman ke User (Admin yang membuatnya).
     */
    public function user()
    {
        // Pastikan Anda memiliki Model User di App\Models\User
        return $this->belongsTo(User::class);
    }
}