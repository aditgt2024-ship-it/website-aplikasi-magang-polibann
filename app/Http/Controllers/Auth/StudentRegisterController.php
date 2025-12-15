// app/Http/Controllers/Auth/RegisterController.php

<?php



use App\Http\Controllers\Controller;
use App\Models\User; // Pastikan menggunakan model yang benar
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
// GANTI NAMA CLASS di sini
class StudentRegisterController extends Controller
{
    // Menampilkan form pendaftaran
    public function showRegistrationForm()
    {
        return view('auth.register'); // Pastikan view ini ada (seperti yang dibuat sebelumnya)
    }

    // Memproses pendaftaran
    public function register(Request $request)
    {
        // 1. VALIDASI DATA
        $request->validate([
            'name' => 'required|string|max:255',
            'student_id' => 'required|string|max:10|unique:users', // Sesuaikan panjang max dan nama tabel
            'email' => 'required|string|email|max:255|unique:users', // Pastikan 'users' adalah nama tabel Anda
            'password' => 'required|string|min:8|confirmed',
        ], [
            // Pesan error kustom (Opsional)
            'student_id.unique' => 'NIM / ID Siswa ini sudah terdaftar.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        // 2. MEMBUAT PENGGUNA BARU
        $user = User::create([
            'name' => $request->name,
            'student_id' => $request->student_id,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'student', // Tetapkan role default agar bukan admin
        ]);

        // 3. (Opsional) LANGSUNG LOGIN DAN REDIRECT
        auth()->login($user);

        return redirect()->route('welcome')->with('success', 'Pendaftaran berhasil! Selamat datang.');
    }
}