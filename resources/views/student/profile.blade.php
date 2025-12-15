<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Siswa Magang</title>
    <!-- Load Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap');
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f7f9fc;
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-lg bg-white shadow-xl rounded-xl p-8 transition-all duration-300">
        <h1 class="text-3xl font-bold text-center text-gray-800 mb-6 border-b pb-3">Profil Siswa</h1>
        
        <!-- Notifikasi Success/Error (Jika ada) -->
        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg relative mb-4" role="alert">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif
        @if (session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg relative mb-4" role="alert">
                <span class="block sm:inline">{{ session('error') }}</span>
            </div>
        @endif

        <!-- Card Detail Profil -->
        <div class="space-y-4">
            <!-- Nama -->
            <div class="p-4 bg-gray-50 rounded-lg">
                <p class="text-sm font-medium text-gray-500">Nama Lengkap</p>
                <p class="text-lg font-semibold text-gray-900">{{ $siswa->name }}</p>
            </div>
            
            <!-- Nomor Induk -->
            <div class="p-4 bg-gray-50 rounded-lg">
                <p class="text-sm font-medium text-gray-500">Nomor Induk</p>
                <p class="text-lg font-semibold text-gray-900">{{ $siswa->nomor_induk ?? 'N/A' }}</p>
            </div>

            <!-- Email -->
            <div class="p-4 bg-gray-50 rounded-lg">
                <p class="text-sm font-medium text-gray-500">Email</p>
                <p class="text-lg font-semibold text-gray-900">{{ $siswa->email }}</p>
            </div>

            <!-- Role (Hak Akses) -->
            <div class="p-4 bg-gray-50 rounded-lg">
                <p class="text-sm font-medium text-gray-500">Jabatan/Role</p>
                <p class="text-lg font-semibold text-blue-600 capitalize">{{ $siswa->role ?? 'Siswa' }}</p>
            </div>
        </div>

        <!-- Tombol Edit -->
        <div class="mt-8 text-center">
            <a href="{{ route('student.edit') }}" class="inline-block w-full py-3 px-4 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg shadow-md transition duration-150 ease-in-out">
                Edit Profil
            </a>
        </div>
       
    </div>
</body>
</html>