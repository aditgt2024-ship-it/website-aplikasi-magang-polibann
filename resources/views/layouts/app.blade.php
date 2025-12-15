<!DOCTYPE html>
<htmls lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>@yield('title') - Absensi Magang POLIBAN</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    body {
      font-family: 'Inter', sans-serif;
      background: linear-gradient(135deg, #1e40af, #3b82f6);
      color: #1f2937;
      position: relative;
      min-height: 100vh;
      overflow-x: hidden;
    }
    body::before {
      content: "";
      position: fixed;
      top: 50%;
      left: 50%;
      width: 400px;
      height: 400px;
      background-image: url('{{ asset('poliban.jpeg') }}');
      background-repeat: no-repeat;
      background-position: center;
      background-size: contain;
      opacity: 0.07;
      transform: translate(-50%, -50%);
      pointer-events: none;
      z-index: 0;
      filter: grayscale(100%);
    }
    main {
      position: relative;
      z-index: 10;
    }
    section {
      background: white;
      border-radius: 0.5rem;
box-shadow: 0 8px 24px rgba(0,0,0,0.12);
    }
  </style>
</head>
<body>

  <header class="bg-white shadow sticky top-0 z-20">
    <div class="max-w-6xl mx-auto flex items-center justify-between px-4 py-3">
      <div class="flex items-center gap-3">
        <img src="{{ asset('poliban.jpeg') }}" alt="Logo POLIBAN" class="w-12 h-12 object-contain" />
        <span class="text-xl font-semibold text-blue-700">Sistem Absensi Magang</span>
      </div>
      <nav class="space-x-4">
        {{-- hover:underline DIHILANGKAN --}}
        <a href="{{ route('absensi.datang.form') }}" class="text-blue-600">Formulir Absensi</a>
        <a href="{{ route('absensi.daftar') }}" class="text-yellow-600">Daftar Hadir</a>
        <a href="{{ route('absensi.grafik') }}" class="text-red-600">Grafik Absensi</a>
      </nav>
    </div>
  </header>

  <main class="max-w-4xl mx-auto p-6 space-y-8">
    @yield('content')
  </main>

</body>
</htmls>