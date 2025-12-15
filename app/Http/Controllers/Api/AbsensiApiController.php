<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AbsensiApiController extends Controller
{
    public function index()
    {
        $absensis = Absensi::with('siswa')->orderBy('tanggal', 'desc')->get();
        return response()->json($absensis);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'siswa_id' => ['required', 'exists:siswas,id'],
            'tanggal' => ['required', 'date'],
            'jam_masuk' => ['nullable', 'date_format:H:i'],
            'jam_pulang' => ['nullable', 'date_format:H:i', 'after_or_equal:jam_masuk'],
            'keterangan' => ['required', Rule::in(['hadir', 'sakit', 'izin'])],
        ]);

        // Cek duplikat absensi per siswa dan tanggal
        $exists = Absensi::where('siswa_id', $validated['siswa_id'])
            ->where('tanggal', $validated['tanggal'])
            ->exists();

        if ($exists) {
            return response()->json(['message' => 'Absensi untuk siswa ini pada tanggal tersebut sudah ada.'], 422);
        }

        $absensi = Absensi::create($validated);

        return response()->json($absensi, 201);
    }
}