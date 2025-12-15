{{-- File: resources/views/auth/login.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Siswa Magang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { background-color: #e9ecef; font-family: 'Poppins', sans-serif; }
        .card-login { border-radius: 1rem; box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15); }
        .btn-login { background-color: #0d6efd; border-color: #0d6efd; }
        .btn-login:hover { background-color: #0b5ed7; border-color: #0b5ed7; }
    </style>
</head>
<body>

<div class="container py-5 h-100">
    <div class="row d-flex justify-content-center align-items-center h-100">
        <div class="col-12 col-md-8 col-lg-6 col-xl-5">
            <div class="card bg-white text-dark card-login">
                <div class="card-body p-5 text-center">

                    <h2 class="fw-bold mb-4 text-uppercase text-primary">Login Siswa Magang</h2>
                    <p class="text-dark-50 mb-5">Masukkan email dan password Anda.</p>

                    @if (session('status'))
                        <div class="alert alert-info">{{ session('status') }}</div>
                    @endif
                    
                    {{-- Form Login --}}
                    <form method="POST" action="{{ route('login') }}"> {{-- Ganti dengan route POST login Anda --}}
                        @csrf
                        
                        {{-- Email --}}
                        <div class="form-outline form-white mb-4 text-start">
                            <label class="form-label" for="email">Email</label>
                            <input type="email" id="email" name="email" class="form-control form-control-lg @error('email') is-invalid @enderror" value="{{ old('email') }}" required autofocus />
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

                        <div class="d-flex justify-content-between mb-4">
                             <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                <label class="form-check-label" for="remember">Ingat Saya</label>
                            </div>
                        </div>
                        
                        <button class="btn btn-login btn-lg px-5" type="submit">
                            <i class="bi bi-box-arrow-in-right me-2"></i>Login
                        </button>
                    </form>
                    
                    <div class="mt-4">
                        <p class="mb-0">Belum punya akun? 
                            {{-- Ganti 'register' dengan route GET register Anda --}}
                            <a href="{{ route('register') }}" class="text-primary fw-bold text-decoration-none">Daftar di sini</a>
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