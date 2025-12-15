<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengumuman;
use Illuminate\Support\Facades\Auth;

class PengumumanController extends Controller
{
    /**
     * Menampilkan daftar semua pengumuman (Halaman Admin Utama Pengumuman).
     */
    // App\Http\Controllers\PengumumanController.php

    // ...

    public function index()
    {
        // Mengambil semua pengumuman untuk ditampilkan di tabel
        $pengumuman = Pengumuman::latest()->get();

        // Memastikan variabel dikirim ke view
        return view('admin.pengumuman.index', compact('pengumuman'));
    }

    // ... (Pastikan create, edit, update, dan destroy juga didefinisikan)
    /**
     * Menampilkan formulir untuk membuat pengumuman baru.
     */
    public function create()
    {
        // Kembalikan view admin/pengumuman/create.blade.php
        return view('admin.pengumuman.create');
    }

    /**
     * Menyimpan pengumuman yang baru dibuat ke database.
     */
    // App\Http\Controllers\PengumumanController.php
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'isi' => 'required|string',
            'aktif' => 'nullable|boolean',
        ]);

        Pengumuman::create([
            'judul' => $request->judul,
            'isi' => $request->isi,
            'aktif' => $request->has('aktif'),
            'tanggal_publikasi' => now(),
        ]);

        return redirect()->route('pengumuman.index')->with('success', 'Pengumuman berhasil dipublikasikan!');
    }

    /**
     * Menampilkan formulir untuk mengedit pengumuman tertentu.
     */
    public function edit(Pengumuman $pengumuman)
    {
        // Menggunakan Route Model Binding, $pengumuman sudah berisi data yang ditemukan
        return view('admin.pengumuman.edit', compact('pengumuman'));
    }

    /**
     * Memperbarui pengumuman tertentu di database.
     */
    public function update(Request $request, Pengumuman $pengumuman)
    {
        // 1. Validasi input
        $request->validate([
            'judul' => 'required|string|max:255',
            'isi' => 'required|string',
            'aktif' => 'nullable|boolean',
        ]);

        // 2. Perbarui pengumuman
        $pengumuman->update([
            'judul' => $request->judul,
            'isi' => $request->isi,
            'aktif' => $request->has('aktif'),
        ]);

        // 3. Redirect kembali
        return redirect()->route('pengumuman.index')->with('success', 'Pengumuman berhasil diperbarui!');
    }

    /**
     * Menghapus pengumuman dari database.
     * Sudah benar, tetapi saya menggunakan Route Model Binding untuk konsistensi.
     */
    public function destroy(Pengumuman $pengumuman)
    {
        // Pengumuman::findOrFail($id) sudah digantikan oleh (Pengumuman $pengumuman)
        $pengumuman->delete();

        return redirect()->route('pengumuman.index')->with('success', 'Pengumuman berhasil dihapus!');
    }
}