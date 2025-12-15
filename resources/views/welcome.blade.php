<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Absensi Magang POLIBAN</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #e3f2fd 0%, #f3e5f5 50%, #e8f5e8 100%);
            color: #1a1a1a;
            overflow-x: hidden;
        }
        .navbar {
            background: linear-gradient(135deg, #0d6efd 0%, #0056b3 100%);
            box-shadow: 0 4px 20px rgba(0,0,0,0.2);
        }
        .navbar-brand, .nav-link, .navbar-text { color: #fff !important; }
        .navbar-brand img { transition: transform 0.3s; }
        .navbar-brand:hover img { transform: scale(1.1); }

        .card-modern {
            border: none;
            border-radius: 1.5rem;
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
            transition: all 0.4s ease;
            position: relative;
            overflow: hidden;
            text-align: center; /* Tambahkan agar konten kartu di tengah */
        }
        .card-modern::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }
        .card-modern:hover::before { left: 100%; }
        .card-modern:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 15px 35px rgba(0,0,0,0.25);
        }

        /* Warna kartu yang lebih beragam */
        .card-datang { background: linear-gradient(135deg, #0d6efd 0%, #0056b3 100%); color: #fff; }
        .card-datang:hover { background: linear-gradient(135deg, #0056b3 0%, #003d82 100%); }

        .card-pulang { background: linear-gradient(135deg, #28a745 0%, #1e7e34 100%); color: #fff; }
        .card-pulang:hover { background: linear-gradient(135deg, #1e7e34 0%, #155724 100%); }

        .card-daftar { background: linear-gradient(135deg, #ffc107 0%, #e0a800 100%); color: #000; }
        .card-daftar:hover { background: linear-gradient(135deg, #e0a800 0%, #d39e00 100%); }

        .card-statistik { background: linear-gradient(135deg, #dc3545 0%, #bd2130 100%); color: #fff; }
        .card-statistik:hover { background: linear-gradient(135deg, #bd2130 0%, #a71e2a 100%); }

        .card-pengumuman { background: linear-gradient(135deg, #6f42c1 0%, #5a32a3 100%); color: #fff; }
        .card-pengumuman:hover { background: linear-gradient(135deg, #5a32a3 0%, #4c2882 100%); }

        .card-admin { background: linear-gradient(135deg, #343a40 0%, #23272b 100%); color: #fff; }
        .card-admin:hover { background: linear-gradient(135deg, #23272b 0%, #1a1e21 100%); }
        
        /* Gaya untuk Tombol Tambah Siswa */
        .btn-tambah-siswa {
            background-color: #ff5722;
            border-color: #ff5722;
            color: #fff;
            transition: background-color 0.3s;
        }
        .btn-tambah-siswa:hover {
            background-color: #f4511e;
            border-color: #f4511e;
            color: #fff;
        }

        /* Gaya untuk Kartu Terkunci */
        .card-locked {
            filter: grayscale(80%); /* Mengaburkan sedikit */
            cursor: not-allowed;
            opacity: 0.7;
        }

        footer {
            background: linear-gradient(135deg, #ff6b6b 0%, #4ecdc4 50%, #45b7d1 100%);
            color: #fff;
            padding: 1.5rem 0;
            position: relative;
        }
        footer::after {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; height: 4px;
            background: linear-gradient(90deg, #ff6b6b, #4ecdc4, #45b7d1);
        }

        main { animation: fadeInUp 1s ease-out; }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .card-modern i { transition: transform 0.3s, color 0.3s; }
        .card-modern:hover i { transform: scale(1.2); color: #ffd700; }
        .footer-logo { width: 50px; margin-bottom: 0.5rem; opacity: 0.8; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg sticky-top shadow">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="{{ route('welcome') }}">
            <img src="poliban.jpg" alt="Logo" width="50" class="me-3">
            <span class="fw-bold fs-4">Absensi Magang POLIBAN</span>
        </a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
            <ul class="navbar-nav mb-2 mb-lg-0 align-items-center">
                @auth
                    
                    {{-- Tautan Tambah Siswa Magang (Hanya untuk Admin) --}}
                    @if(auth()->user()->role === 'admin')
                    <li class="nav-item me-3">
                        <a class="btn btn-tambah-siswa btn-sm fw-semibold" href="{{ route('admin.student.create') }}">
                            <i class="bi bi-person-plus-fill me-1"></i> Tambah Siswa Magang
                        </a>
                    </li>
                    @endif
                    
                    <li class="nav-item"><a class="nav-link fw-semibold" href="{{ route('student.profile') }}">Profil</a></li>
                    <li class="nav-item ms-lg-2">
                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button class="btn btn-outline-light btn-sm fw-semibold">Keluar</button>
                        </form>
                    </li>
                @endauth
                @guest
                    <li class="nav-item"><a class="nav-link fw-semibold" href="{{ route('login') }}">Login</a></li>
                    <li class="nav-item ms-lg-2"><a class="btn btn-warning btn-sm fw-semibold" href="{{ route('register') }}">Daftar</a></li>
                @endguest
            </ul>
        </div>
    </div>
</nav>

<main class="container my-5 position-relative z-10">
    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="alert alert-success rounded-3 shadow-sm">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger rounded-3 shadow-sm">{{ session('error') }}</div>
    @endif

    <h1 class="text-center mb-5 fw-bold text-dark">Selamat Datang di Sistem Absensi Magang</h1>

    {{-- Pengumuman Ringkas --}}
    <div class="card card-modern mb-5 p-4 border-info shadow-lg">
        <h5 class="card-title fw-bold text-primary mb-3"><i class="bi bi-info-circle-fill me-2"></i>Pengumuman Terbaru</h5>
        <p class="card-text">Pendaftaran magang periode berikutnya akan dibuka pada 1 Januari 2026. Semua absensi harian wajib menggunakan fitur Geolocation.</p>
        
        @auth
            <a href="{{ route('pengumuman.index') }}" class="link-primary fw-semibold text-decoration-none">
                Lihat Semua Pengumuman <i class="bi bi-arrow-right"></i>
            </a>
        @else
            <a href="{{ route('login') }}" class="link-danger fw-semibold text-decoration-none">
                <i class="bi bi-lock-fill me-1"></i> Login untuk Akses Penuh ke Pengumuman
            </a>
        @endauth
    </div>

    <h2 class="text-center mb-4 fw-semibold text-secondary">Menu Utama Absensi</h2>
    
    {{-- Menu Utama (Semua dilindungi oleh @auth) --}}
    <div class="row g-4 justify-content-center">
        
        {{-- Absensi Datang --}}
        <div class="col-6 col-md-4">
            @auth
                <a href="{{ route('absensi.datang.form') }}" class="text-decoration-none">
                    <div class="card card-modern py-4 card-datang">
                        <div class="mb-3"><i class="bi bi-box-arrow-in-right fs-1"></i></div>
                        <div class="fw-bold fs-5">Absensi Datang</div>
                    </div>
                </a>
            @else
                <a href="{{ route('login') }}" class="text-decoration-none">
                    <div class="card card-modern py-4 card-datang card-locked">
                        <div class="mb-3"><i class="bi bi-lock-fill fs-1"></i></div>
                        <div class="fw-bold fs-5">Login untuk Absen</div>
                    </div>
                </a>
            @endauth
        </div>

        {{-- Absensi Pulang --}}
        <div class="col-6 col-md-4">
            @auth
                <a href="{{ route('absensi.pulang.form') }}" class="text-decoration-none">
                    <div class="card card-modern py-4 card-pulang">
                        <div class="mb-3"><i class="bi bi-box-arrow-left fs-1"></i></div>
                        <div class="fw-bold fs-5">Absensi Pulang</div>
                    </div>
                </a>
            @else
                <a href="{{ route('login') }}" class="text-decoration-none">
                    <div class="card card-modern py-4 card-pulang card-locked">
                        <div class="mb-3"><i class="bi bi-lock-fill fs-1"></i></div>
                        <div class="fw-bold fs-5">Login untuk Absen</div>
                    </div>
                </a>
            @endauth
        </div>

        {{-- Daftar Kehadiran --}}
        <div class="col-6 col-md-4">
            @auth
                <a href="{{ route('absensi.daftar') }}" class="text-decoration-none">
                    <div class="card card-modern py-4 card-daftar">
                        <div class="mb-3"><i class="bi bi-list-check fs-1"></i></div>
                        <div class="fw-bold fs-5">Daftar Kehadiran</div>
                    </div>
                </a>
            @else
                <a href="{{ route('login') }}" class="text-decoration-none">
                    <div class="card card-modern py-4 card-daftar card-locked">
                        <div class="mb-3"><i class="bi bi-lock-fill fs-1"></i></div>
                        <div class="fw-bold fs-5">Login untuk Cek Daftar</div>
                    </div>
                </a>
            @endauth
        </div>
        
        {{-- Statistik Absensi --}}
        <div class="col-6 col-md-4">
            @auth
                <a href="{{ route('absensi.grafik') }}" class="text-decoration-none">
                    <div class="card card-modern py-4 card-statistik">
                        <div class="mb-3"><i class="bi bi-bar-chart-line fs-1"></i></div>
                        <div class="fw-bold fs-5">Statistik Absensi</div>
                    </div>
                </a>
            @else
                <a href="{{ route('login') }}" class="text-decoration-none">
                    <div class="card card-modern py-4 card-statistik card-locked">
                        <div class="mb-3"><i class="bi bi-lock-fill fs-1"></i></div>
                        <div class="fw-bold fs-5">Login untuk Statistik</div>
                    </div>
                </a>
            @endauth
        </div>

        {{-- Pengumuman (Kartu Menu) --}}
        <div class="col-6 col-md-4">
            @auth
                <a href="{{ route('pengumuman.index') }}" class="text-decoration-none">
                    <div class="card card-modern py-4 card-pengumuman">
                        <div class="mb-3"><i class="bi bi-megaphone fs-1"></i></div>
                        <div class="fw-bold fs-5">Pengumuman</div>
                    </div>
                </a>
            @else
                <a href="{{ route('login') }}" class="text-decoration-none">
                    <div class="card card-modern py-4 card-pengumuman card-locked">
                        <div class="mb-3"><i class="bi bi-lock-fill fs-1"></i></div>
                        <div class="fw-bold fs-5">Pengumuman (Login)</div>
                    </div>
                </a>
            @endauth
        </div>

        {{-- Area Admin --}}
        <div class="col-6 col-md-4">
            @if(auth()->check() && auth()->user()->role === 'admin')
                <a href="{{ route('admin.form') }}" class="text-decoration-none">
                    <div class="card card-modern py-4 card-admin">
                        <div class="mb-3"><i class="bi bi-shield-lock fs-1"></i></div>
                        <div class="fw-bold fs-5">Area Admin</div>
                    </div>
                </a>
            @else
                {{-- Arahkan ke rute login admin, anggap route admin.login ada --}}
                <a href="{{ route('admin.login') }}" class="text-decoration-none">
                    <div class="card card-modern py-4 card-admin card-locked">
                        <div class="mb-3"><i class="bi bi-shield-lock-fill fs-1"></i></div>
                        <div class="fw-bold fs-5">Area Admin (Login)</div>
                    </div>
                </a>
            @endif
        </div>
    </div>
</main>

<footer class="text-center mt-5">
    <img src="poliban.jpg" alt="Logo Footer" class="footer-logo">
    <p class="mb-0 fw-semibold">&copy; 2025 Absensi Magang POLIBAN</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>