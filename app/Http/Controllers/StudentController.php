<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule; // Pastikan ini di-import

class StudentController extends Controller
{
    /**
     * Menampilkan halaman data profil mahasiswa.
     * Data mahasiswa yang sedang login diambil di sini.
     */
    public function showProfile()
    {
        // Ambil data mahasiswa yang sedang login
        $student = Auth::user();

        return view('profile', [ // Pastikan nama file blade Anda adalah 'profile.blade.php'
            'student' => $student
        ]);
    }

    /**
     * Memperbarui (menyimpan) data profil mahasiswa.
     */
    public function updateProfile(Request $request)
    {
        // 1. Ambil data user yang sedang login
        $student = Auth::user();

        // 2. Validasi Input
        $request->validate([
            'name' => 'required|string|max:255',
            'new_password' => 'nullable|min:8|confirmed', // 'confirmed' memastikan field konfirmasi cocok
        ]);

        // 3. Update Nama
        $student->name = $request->input('name');

        // 4. Update Password (jika ada input password baru)
        if ($request->filled('new_password')) {
            // Gunakan Hash::make() untuk mengenkripsi password sebelum disimpan
            $student->password = Hash::make($request->input('new_password'));
        }

        // 5. Simpan perubahan ke database
        $student->save();

        // 6. Redirect kembali dengan pesan sukses
        return redirect()->route('student.profile')->with('success', 'Data Profil berhasil diperbarui!');
    }
}
