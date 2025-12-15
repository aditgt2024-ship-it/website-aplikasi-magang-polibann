<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Attendance;

class AdminController extends Controller
{
    // Tampilkan form login admin
    public function showPasswordForm()
    {
        return view('admin.login');
    }

    // Proses login admin
    public function checkPassword(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            session(['is_admin' => true]);
            return redirect()->route('admin.dashboard')->with('success', 'Berhasil login sebagai admin.');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ]);
    }

    // Dashboard admin, tampilkan semua absensi
    public function dashboard()
    {
        $attendances = Attendance::latest()->get();
        return view('admin.dashboard', compact('attendances'));
    }

    // Edit absensi
    public function edit($id)
    {
        $attendance = Attendance::findOrFail($id);
        return view('admin.edit', compact('attendance'));
    }

    // Update absensi
    public function update(Request $request, $id)
    {
        $attendance = Attendance::findOrFail($id);
        $attendance->update($request->all());
        return redirect()->route('admin.dashboard')->with('success', 'Absensi berhasil diupdate.');
    }

    // Hapus absensi
    public function destroy($id)
    {
        $attendance = Attendance::findOrFail($id);
        $attendance->delete();
        return redirect()->route('admin.dashboard')->with('success', 'Absensi berhasil dihapus.');
    }
}
