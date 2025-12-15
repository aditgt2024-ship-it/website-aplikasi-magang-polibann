<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Siswa Magang</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #f0f9ff, #cbe8ff); /* Latar belakang lebih cerah */
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: flex-start; /* Mulai dari atas */
            padding-top: 50px;
        }
        .profile-card {
            background: white;
            border-radius: 1.5rem;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            max-width: 90%;
            width: 500px;
            padding: 30px;
            text-align: center;
            border-top: 6px solid #3b82f6; /* Garis biru di atas */
        }
        .data-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 0;
            border-bottom: 1px solid #e5e7eb;
        }
        .data-row:last-child {
            border-bottom: none;
        }
    </style>
</head>
<body>

    <div class="profile-card">
        <h1 class="text-3xl font-extrabold text-gray-800 mb-6">Profil Siswa Magang</h1>
        
        <!-- Area Foto Profil -->
        <div class="mb-8 flex flex-col items-center">
            <!-- Ganti URL ini dengan foto profil siswa yang sebenarnya jika sudah ada -->
            <img 
                src="https://placehold.co/150x150/93c5fd/ffffff?text=FOTO+SISWA" 
                alt="Foto Siswa" 
                class="w-36 h-36 rounded-full object-cover ring-4 ring-blue-400 ring-offset-4 shadow-lg"
                onerror="this.onerror=null; this.src='https://placehold.co/150x150/93c5fd/ffffff?text=FOTO';"
            />
            <h2 class="text-2xl font-bold text-blue-700 mt-4">Budi Santoso</h2>
            <p class="text-gray-500 font-semibold">Peserta Magang - Jurusan Teknik Komputer</p>
        </div>

        <!-- Area Detail Informasi -->
        <div class="text-left space-y-4">
            
            <div class="data-row">
                <span class="font-medium text-gray-600">Nomor Induk Siswa Nasional (NISN)</span>
                <span class="font-bold text-gray-800">0098765432</span>
            </div>

            <div class="data-row">
                <span class="font-medium text-gray-600">Asal Sekolah</span>
                <span class="font-bold text-gray-800">SMK Negeri 1 Bandung</span>
            </div>
            
            <div class="data-row">
                <span class="font-medium text-gray-600">Pembimbing Lapangan</span>
                <span class="font-bold text-gray-800">Ibu Rina, S.T.</span>
            </div>

            <div class="data-row">
                <span class="font-medium text-gray-600">Tanggal Mulai Magang</span>
                <span class="font-bold text-gray-800">01 September 2025</span>
            </div>

        </div>

        <!-- Tombol Aksi -->
        <div class="mt-8">
            <!-- Ganti route 'dashboard' dengan route yang sesuai di proyek Laravel Anda -->
            <a href="{{ route('welcome') }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-xl shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-150 ease-in-out">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Kembali ke Dashboard
            </a>
        </div>
    </div>

</body>
</html>
