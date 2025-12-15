<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulir Absensi Datang</title>
    
    {{-- Memuat Bootstrap 5 CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    {{-- Memuat Bootstrap Icons (Opsional, untuk ikon) --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <style>
        body {
            background-color: #f8f9fa;
        }
    </style>
</head>
<body>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white text-center">
                    <h4 class="mb-0">{{ __('Formulir Absensi Datang') }}</h4>
                </div>

                <div class="card-body p-4">
                    {{-- Feedback Messages (Success/Error) --}}
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif
                    @if (session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('absensi.datang.store') }}">
                        @csrf 
                        
                        {{-- 1. INPUT ID Siswa Manual --}}
                        <div class="mb-3">
                            <label for="student_id" class="form-label fw-bold">NIM / ID Siswa</label>
                            <input type="text" class="form-control @error('student_id') is-invalid @enderror" 
                                id="student_id" name="student_id" required 
                                value="{{ old('student_id') }}" placeholder="Masukkan NIM atau ID Siswa">
                            @error('student_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <hr>

                        {{-- 2. Informasi Waktu Server --}}
                        <div class="mb-3">
                            <label for="waktu" class="form-label fw-bold">Waktu Server</label>
                            <input type="text" class="form-control" id="waktu" 
                       value="{{ now()->setTimezone('Asia/Makassar')->format('d M Y, H:i:s') }} WITA" disabled>
                            <div class="form-text text-muted">Waktu ini dicatat oleh server saat absensi dikirim.</div>
                        </div>

                        <hr>

                        {{-- 3. Lokasi Check-in --}}
                        <div class="mb-3">
                            <label for="displayed_location" class="form-label fw-bold">Status Lokasi Datang</label>
                            
                            {{-- Input yang ditampilkan ke pengguna --}}
                            <input type="text" class="form-control" id="displayed_location" 
                                placeholder="Mencari lokasi (pastikan GPS aktif)..." disabled>
                            
                            {{-- Input tersembunyi yang akan dikirim ke controller --}}
                            <input type="hidden" name="check_in_location" id="check_in_location" value="">
                            
                            <div class="form-text text-danger" id="location_hint">Membutuhkan izin lokasi untuk absen.</div>
                        </div>
                        
                        {{-- Tombol Submit (Tombol Kirim) --}}
                        <div class="d-grid gap-2 mt-4">
                            <button type="submit" id="submit_button" class="btn btn-success btn-lg" disabled>
                                <i class="bi bi-geo-alt-fill me-2"></i> Absen Datang Sekarang (Kirim)
                            </button>
                        </div>
                        {{-- TOMBOL KEMBALI BARU --}}
                <div class="card-footer text-center">
                    <a href="{{ route('welcome') }}" class="btn btn-outline-secondary w-75">
                        <i class="bi bi-arrow-left-circle me-2"></i> Kembali ke Beranda
                    </a>
                </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Memuat Bootstrap 5 JS --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

{{-- Skrip Geolocation (JavaScript) --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // ID input lokasi untuk Datang adalah check_in_location
        const locationInput = document.getElementById('check_in_location'); 
        const displayedLocation = document.getElementById('displayed_location');
        const submitButton = document.getElementById('submit_button');
        const locationHint = document.getElementById('location_hint');
        const form = document.querySelector('form');

        // Nonaktifkan tombol dan siapkan indikator loading
        submitButton.disabled = true;
        submitButton.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Mencari Lokasi...';
        displayedLocation.placeholder = 'Sedang mendapatkan koordinat...';

        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(
                function(position) {
                    const lat = position.coords.latitude;
                    const lon = position.coords.longitude;
                    
                    // Sukses: Isi input, aktifkan tombol
                    locationInput.value = `${lat},${lon}`; 
                    displayedLocation.value = `Lokasi Ditemukan! (${lat.toFixed(4)}, ${lon.toFixed(4)})`;
                    displayedLocation.classList.add('is-valid');
                    displayedLocation.classList.remove('is-invalid');

                    locationHint.textContent = "Lokasi berhasil didapatkan. Anda dapat Absen sekarang.";
                    locationHint.classList.remove('text-danger');
                    locationHint.classList.add('text-success');

                    submitButton.disabled = false;
                    submitButton.innerHTML = '<i class="bi bi-geo-alt-fill me-2"></i> Absen Datang Sekarang (Kirim)';
                },
                function(error) {
                    // Gagal: Tampilkan pesan error, tombol tetap nonaktif
                    let errorMessage;
                    switch(error.code) {
                        case error.PERMISSION_DENIED:
                            errorMessage = "Izin lokasi ditolak oleh pengguna.";
                            break;
                        case error.POSITION_UNAVAILABLE:
                            errorMessage = "Informasi lokasi tidak tersedia.";
                            break;
                        case error.TIMEOUT:
                            errorMessage = "Permintaan lokasi habis waktu (timeout).";
                            break;
                        default:
                            errorMessage = "Terjadi kesalahan yang tidak diketahui saat mencari lokasi.";
                            break;
                    }
                    
                    displayedLocation.value = "GAGAL: " + errorMessage;
                    displayedLocation.classList.add('is-invalid');
                    locationHint.textContent = "Absensi Gagal. " + errorMessage;
                    
                    submitButton.innerHTML = '<i class="bi bi-x-circle me-2"></i> Gagal Mendapatkan Lokasi';
                },
                {
                    enableHighAccuracy: true,
                    timeout: 5000,
                    maximumAge: 0
                }
            );
        } else {
            // Browser tidak mendukung
            displayedLocation.value = "Browser Anda tidak mendukung Geolocation API.";
            displayedLocation.classList.add('is-invalid');
            locationHint.textContent = "Absensi Gagal: Geolocation tidak didukung.";
            submitButton.innerHTML = '<i class="bi bi-x-circle me-2"></i> Browser Tidak Didukung';
        }
        
        // Pencegahan double-submission
        form.addEventListener('submit', function() {
            submitButton.disabled = true;
            submitButton.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Mengirim Absensi...';
        });
    });
</script>

</body>
</html>