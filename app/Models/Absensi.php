<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Absensi extends Model
{
    use HasFactory;

    // Tambahkan semua kolom yang boleh diisi melalui Absensi::create()
    protected $fillable = [
        'nama',
        'tanggal',
        'jam_masuk',
        'jam_pulang',
        'status',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];
}