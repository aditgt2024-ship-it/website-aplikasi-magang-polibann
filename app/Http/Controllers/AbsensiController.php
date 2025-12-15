<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\InternshipAttendance;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Models\User; // <-- Model Siswa/Pengguna

class AbsensiController extends Controller
{
    // ... (Anda dapat menempatkan metode lain di sini jika ada, seperti showProfile, editProfile, dll.) ...

    public function index()
    {
        return redirect()->route('dashboard');
    }

    /**
     * FUNGSI PEMBANTU: Mencari ID Siswa berdasarkan Nama atau ID numerik.
     * Ini harus berada di dalam tubuh kelas AbsensiController.
     */
    protected function getStudentIdByNameOrId($input)
    {
        // Hapus spasi di awal/akhir input
        $trimmedInput = trim($input);

        // Cari Siswa (Asumsi tabel: users, kolom nama: name)
        $student = User::where('name', $trimmedInput)
            // Opsional: Coba cari juga berdasarkan ID jika input berupa angka
            ->orWhere('id', $trimmedInput)
            ->first();

        return $student;
    }


    // ==========================================================
    // BAGIAN ABSENSI DATANG (CREATE) - Menggunakan Nama Siswa
    // ==========================================================

    public function showDatangForm()
    {
        return view('absensi.datang_form');
    }

    /**
     * Memproses dan menyimpan data Absensi Datang (CREATE record baru).
     */
    public function storeDatang(Request $request)
    {
        // 1. VALIDASI UNTUK NAMA/STRING
        $request->validate([
            'student_id' => 'required|string|max:255',
            'check_in_location' => 'required|string',
        ]);

        $studentNameOrID = $request->student_id;
        $today = now()->toDateString();

        // 2. CARI ID SISWA BERDASARKAN INPUT NAMA
        $student = $this->getStudentIdByNameOrId($studentNameOrID); // Panggilan fungsi yang sekarang terjamin ada

        if (!$student) {
            return redirect()->back()->withInput()->with('error', "Nama atau ID '{$studentNameOrID}' tidak ditemukan dalam sistem.");
        }

        $studentId = $student->id;

        // 3. Pengecekan Duplikasi Final
        $existingAttendance = InternshipAttendance::where('student_id', $studentId)
            ->whereDate('attendance_date', $today)
            ->first();

        if ($existingAttendance && $existingAttendance->check_in_time) {
            return redirect()->back()->withInput()->with('error', "Absensi Datang untuk {$student->name} sudah tercatat hari ini.");
        }

        // 4. Buat record absensi baru
        try {
            InternshipAttendance::create([
                'student_id' => $studentId, // ID diambil dari hasil pencarian
                'attendance_date' => $today,
                'check_in_time' => now(),
                'check_in_location' => $request->check_in_location,
                'status' => 'Hadir',
            ]);
        } catch (\Exception $e) {
            Log::error("Gagal menyimpan Absensi Datang untuk ID {$studentId}: " . $e->getMessage());

            // --- PERUBAHAN DEBUG UNTUK MENAMPILKAN ERROR DB ASLI ---
            $errorMessage = "Gagal menyimpan data (DB Error): " . $e->getMessage();
            return redirect()->back()->withInput()->with('error', $errorMessage);
            // --------------------------------------------------------
        }


        return redirect()->back()->with('success', "Absensi Datang untuk {$student->name} berhasil dicatat!");
    }

    // ==========================================================
    // BAGIAN ABSENSI PULANG (UPDATE) - Menggunakan Nama Siswa
    // ==========================================================

    public function showPulangForm()
    {
        return view('absensi.pulang_form');
    }

    /**
     * Memproses dan menyimpan data Absensi Pulang (UPDATE record yang sudah ada).
     */
    public function storePulang(Request $request)
    {
        // 1. VALIDASI UNTUK NAMA/STRING
        $request->validate([
            'student_id' => 'required|string|max:255',
            'check_out_location' => 'required|string',
        ]);

        $studentNameOrID = $request->student_id;
        $today = now()->toDateString();

        // 2. CARI ID SISWA BERDASARKAN INPUT NAMA
        $student = $this->getStudentIdByNameOrId($studentNameOrID);

        if (!$student) {
            return redirect()->back()->withInput()->with('error', "Nama atau ID '{$studentNameOrID}' tidak ditemukan dalam sistem.");
        }

        $studentId = $student->id;

        // 3. Cari record Absensi Datang hari ini
        $attendance = InternshipAttendance::where('student_id', $studentId)
            ->whereDate('attendance_date', $today)
            ->first();

        // 4. Guard: Pastikan record ada dan belum pulang
        if (!$attendance || !$attendance->check_in_time) {
            $message = "Siswa ({$student->name}): Absensi Datang belum tercatat hari ini. Harap Datang terlebih dahulu.";
            return redirect()->back()->withInput()->with('error', $message);
        }

        if ($attendance->check_out_time) {
            return redirect()->back()->withInput()->with('error', "Siswa ({$student->name}): Sudah Absensi Pulang hari ini.");
        }


        // 5. Update record absensi dengan waktu pulang
        try {
            $attendance->update([
                'check_out_time' => now(), // Waktu Pulang saat ini (DATETIME)
                'check_out_location' => $request->check_out_location,
            ]);
        } catch (\Exception $e) {
            Log::error("Gagal menyimpan Absensi Pulang untuk ID {$studentId}: " . $e->getMessage());

            // --- PERUBAHAN DEBUG UNTUK MENAMPILKAN ERROR DB ASLI ---
            $errorMessage = "Gagal menyimpan Pulang (DB Error): " . $e->getMessage();
            return redirect()->back()->withInput()->with('error', $errorMessage);
            // --------------------------------------------------------
        }


        // 6. Hitung Durasi Kerja (Penting!)
        $checkIn = Carbon::parse($attendance->check_in_time);
        $checkOut = Carbon::parse($attendance->check_out_time);

        $duration = $checkIn->diff($checkOut);
        $durationString = $duration->h . ' jam ' . $duration->i . ' menit';

        return redirect()->back()->with('success', "Absensi Pulang untuk {$student->name} berhasil dicatat! Total waktu magang hari ini: " . $durationString);
    }
    
    // ==========================================================
    // BAGIAN MENAMPILKAN DAFTAR KEHADIRAN (METHOD YANG HILANG)
    // ==========================================================

    /**
     * Menampilkan daftar riwayat kehadiran magang/internship.
     * Menggunakan pagination untuk performa yang lebih baik.
     */
    // App\Http\Controllers\AbsensiController.php

    public function daftarHadir()
    {
        // Mengubah relasi yang dimuat dari 'user' menjadi 'student'
        $daftarAbsensi = InternshipAttendance::with('student')
            ->orderBy('attendance_date', 'desc')
            ->orderBy('check_in_time', 'desc')
            ->paginate(15);

        // Pastikan nama variabel yang dikirim ke view sama dengan yang digunakan di view Anda ($attendances atau $daftarAbsensi)
        // Berdasarkan kode view Anda, variabel di view adalah $attendances.
        // Kirim menggunakan nama variabel yang sama.
        return view('absensi.daftar', ['attendances' => $daftarAbsensi]); // Menggunakan 'attendances' agar sesuai view Anda
    }

    public function grafik()
    {
        // Untuk menghilangkan error 500, kita kembalikan view.
        // Anda perlu membuat file view ini di langkah berikutnya.
        return view('absensi.grafik_absensi');
    }
}