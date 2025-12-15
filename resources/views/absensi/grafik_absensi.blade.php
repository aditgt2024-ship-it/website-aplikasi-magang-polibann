{{-- File: resources/views/absensi/grafik_absensi.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Statistik Absensi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>
<body>

<div class="container my-5">
    <div class="card shadow">
        <div class="card-header bg-danger text-white">
            <h4 class="mb-0"><i class="bi bi-bar-chart-line me-2"></i> Statistik Absensi Siswa Magang</h4>
        </div>
        <div class="card-body">
            <p class="lead">Halaman ini akan menampilkan grafik dan ringkasan data kehadiran siswa.</p>
            
            {{-- Placeholder untuk Grafik --}}
            <div class="alert alert-info text-center mt-4 p-4">
                Area untuk menampilkan visualisasi data (misalnya, grafik kehadiran bulanan, tingkat keterlambatan).
                <br>
                Anda bisa menggunakan library seperti **Chart.js** di sini.
            </div>

            <div class="row mt-4">
                <div class="col-md-6 mb-3">
                    <div class="card text-center bg-light">
                        <div class="card-body">
                            <h5 class="card-title">Total Siswa Terdaftar</h5>
                            <p class="fs-2 fw-bold">--</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="card text-center bg-light">
                        <div class="card-body">
                            <h5 class="card-title">Kehadiran Hari Ini</h5>
                            <p class="fs-2 fw-bold">--</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
        <div class="card-footer text-center">
            <a href="{{ route('welcome') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left-circle me-2"></i> Kembali ke Dashboard
            </a>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>