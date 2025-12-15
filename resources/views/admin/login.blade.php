<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Absensi Magang POLIBAN</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <!-- Google Fonts untuk font yang lebih keren -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
            color: #1a1a1a;
            overflow-x: hidden;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Header dengan gradien */
        .navbar {
            background: linear-gradient(135deg, #0d6efd 0%, #0056b3 100%);
            box-shadow: 0 4px 20px rgba(0,0,0,0.2);
        }
        .navbar-brand, .nav-link, .navbar-text {
            color: #ffffff !important;
        }
        .navbar-brand img {
            transition: transform 0.3s;
        }
        .navbar-brand:hover img {
            transform: scale(1.1);
        }

        /* Card modern dengan efek keren */
        .card-modern {
            border: none;
            border-radius: 1.5rem;
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
            transition: all 0.4s ease;
            position: relative;
            overflow: hidden;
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
        .card-modern:hover::before {
            left: 100%;
        }
        .card-modern:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 15px 35px rgba(0,0,0,0.25);
        }

        /* Footer dengan gradien */
        footer {
            background: linear-gradient(135deg, #0d6efd 0%, #0056b3 100%);
            color: #ffffff;
            padding: 1.5rem 0;
            position: relative;
            margin-top: auto;
        }
        footer::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #ff6b6b, #4ecdc4, #45b7d1);
        }

        /* Watermark logo dengan efek blur */
        body::before {
            content: "";
            position: fixed;
            top: 50%;
            left: 50%;
            width: 400px;
            height: 400px;
            background-image: url('https://share.google/P6dtbOwGiXhbK0Phc');
            background-repeat: no-repeat;
            background-size: contain;
            background-position: center;
            opacity: 0.08;
            transform: translate(-50%, -50%) rotate(-15deg);
            pointer-events: none;
            z-index: -1;
            filter: blur(1px);
        }

        /* Form styling */
        .form-control {
            border-radius: 0.75rem;
            border: 2px solid #ddd;
            transition: border-color 0.3s, box-shadow 0.3s;
        }
        .form-control:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
        }
        .btn-primary {
            background: linear-gradient(135deg, #0d6efd 0%, #0056b3 100%);
            border: none;
            border-radius: 0.75rem;
            padding: 0.75rem 2rem;
            font-weight: 600;
            transition: all 0.3s;
        }
        .btn-primary:hover {
            background: linear-gradient(135deg, #0056b3 0%, #003d82 100%);
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }

        /* Tambahan logo di footer */
        .footer-logo {
            width: 50px;
            margin-bottom: 0.5rem;
            opacity: 0.8;
        }

        /* Animasi untuk form */
        .login-form {
            animation: fadeInUp 1s ease-out;
        }
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg sticky-top shadow">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="#">
            <img src="https://share.google/P6dtbOwGiXhbK0Phc" alt="Logo" width="50" class="me-3">
            <span class="fw-bold fs-4">Absensi Magang POLIBAN</span>
        </a>
        <div class="collapse navbar-collapse justify-content-end">
            <ul class="navbar-nav mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link fw-semibold" href="{{ route('login') }}">Login</a></li>
            </ul>
        </div>
    </div>
</nav>

<main class="container my-5 position-relative z-10 flex-grow-1 d-flex align-items-center justify-content-center">
    <div class="row justify-content-center w-100">
        <div class="col-md-6 col-lg-4">
            <div class="card card-modern p-4 login-form">
                <div class="text-center mb-4">
                    <img src="https://share.google/P6dtbOwGiXhbK0Phc" alt="Logo" width="80" class="mb-3">
                    <h3 class="fw-bold text-primary">Login</h3>
                    <p class="text-muted">Masuk ke akun Anda</p>
                </div>

                {{-- Notifikasi --}}
                @if(session('success'))
                    <div class="alert alert-success rounded-3 mb-3">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger rounded-3 mb-3">{{ session('error') }}</div>
                @endif

                <form action="{{ route('login') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">Email atau Username</label>
                        <input type="text" class="form-control" id="email" name="email" value="{{ old('email') }}" required>
                        @error('email')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label fw-semibold">Password</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                        @error('password')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">Masuk</button>
                    </div>
                </form>

                <div class="text-center mt-3">
                    <a href="#" class="text-decoration-none text-muted">Lupa Password?</a>
                </div>
            </div>
        </div>
    </div>
</main>

<footer class="text-center">
    <img src="https://share.google/P6dtbOwGiXhbK0Phc" alt="Logo Footer" class="footer-logo">
    <p class="mb-0 fw-semibold">&copy; 2025 Absensi Magang POLIBAN</p>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
