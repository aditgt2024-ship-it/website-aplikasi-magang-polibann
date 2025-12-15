{{-- File: resources/views/auth/register.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun Siswa Magang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { background-color: #e9ecef; font-family: 'Poppins', sans-serif; }
        .card-register { border-radius: 1rem; box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15); }
        .btn-register { background-color: #0d6efd; border-color: #0d6efd; }
        .btn-register:hover { background-color: #0b5ed7; border-color: #0b5ed7; }
    </style>
</head>
<body>

<div class="container py-5 h-100">
    <div class="row d-flex justify-content-center align-items-center h-100">
        <div class="col-12 col-md-8 col-lg-6 col-xl-5">
            <div class="card bg-white text-dark card-register">
                <div class="card-body p-5 text-center">

                    <h2 class="fw-bold mb-4 text-uppercase text-primary">Daftar Akun Siswa Magang</h2>
                    <p class="text-dark-50 mb-5">Silakan isi formulir di bawah untuk membuat akun baru.</p>

                    {{-- Feedback Messages --}}
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif
                    
                    {{-- Form Pendaftaran --}}
                    <form method="POST" action="{{ route('register') }}"> {{-- Ganti dengan route POST register Anda --}}
                        @csrf
                        
                        {{-- Nama Lengkap --}}
                        <div class="form-outline form-white mb-4 text-start">
                            <label class="form-label" for="name">Nama Lengkap</label>
                            <input type="text" id="name" name="name" class="form-control form-control-lg @error('name') is-invalid @enderror" value="{{ old('name') }}" required autofocus />
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- NIM / ID Siswa --}}
                        <div class="form-outline form-white mb-4 text-start">
                            <label class="form-label" for="student_id">NIM / ID Siswa</label>
                            <input type="text" id="student_id" name="student_id" class="form-control form-control-lg @error('student_id') is-invalid @enderror" value="{{ old('student_id') }}" required />
                            @error('student_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Email --}}
                        <div class="form-outline form-white mb-4 text-start">
                            <label class="form-label" for="email">Email</label>
                            <input type="email" id="email" name="email" class="form-control form-control-lg @error('email') is-invalid @enderror" value="{{ old('email') }}" required />
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Password --}}
                        <div class="form-outline form-white mb-4 text-start">
                            <label class="form-label" for="password">Password</label>
                            <input type="password" id="password" name="password" class="form-control form-control-lg @error('password') is-invalid @enderror" required />
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Konfirmasi Password --}}
                        <div class="form-outline form-white mb-4 text-start">
                            <label class="form-label" for="password_confirmation">Konfirmasi Password</label>
                            <input type="password" id="password_confirmation" name="password_confirmation" class="form-control form-control-lg" required />
                        </div>
                        
                        <button class="btn btn-register btn-lg px-5 mt-3" type="submit">
                            <i class="bi bi-person-plus-fill me-2"></i>Daftar Sekarang
                        </button>
                    </form>
                    
                    <div class="mt-4">
                        <p class="mb-0">Sudah punya akun? 
                            <a href="{{ route('login') }}" class="text-primary fw-bold text-decoration-none">Login di sini</a>
                        </p>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>