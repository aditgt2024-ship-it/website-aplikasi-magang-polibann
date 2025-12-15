<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Data Profil - Absensi Magang POLIBAN</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #f0f9ff, #dbeafe); 
            color: #1f2937;
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* Styling konsisten dengan dashboard utama */
        section {
            background: white;
            border-radius: 1.5rem;
            box-shadow: 0 15px 40px rgba(0,0,0,0.1);
        }
    </style>
</head>

<body>

    <header class="bg-white shadow sticky top-0 z-20">
        <div class="max-w-6xl mx-auto flex items-center justify-between px-4 py-3">
            
            <div class="flex items-center gap-3">
                <a href="{{ route('welcome') }}" class="w-10 h-10 flex items-center justify-center bg-blue-600 rounded-full text-white font-bold text-xl border-2 border-blue-700 hover:bg-blue-700 transition">
                    PB
                </a>
                <span class="text-xl font-extrabold text-blue-800 hidden sm:block">Data Profil Magang</span>
                <span class="text-xl font-extrabold text-blue-800 sm:hidden">Profil POLIBAN</span>
            </div>
            
            <div class="flex items-center space-x-3">
                <a href="{{ route('welcome') }}" class="flex items-center px-4 py-2 text-sm font-semibold text-gray-700 bg-gray-100 rounded-full hover:bg-gray-200 transition duration-150">
                    <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    Kembali
                </a>
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="flex items-center px-4 py-2 text-sm font-semibold text-white bg-red-600 rounded-full hover:bg-red-700 transition duration-150 shadow-md">
                        <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </header>

    <main class="max-w-4xl mx-auto p-4 sm:p-6 space-y-8 mt-10">
        
        <h1 class="text-3xl font-extrabold text-blue-800 text-center">Data Profil Magang</h1>
        <p class="text-center text-gray-600">Kelola dan perbarui informasi pribadi serta lihat detail magang Anda.</p>
        
        ---

        <section class="p-6 md:p-8">
            <h2 class="text-2xl font-bold text-blue-700 mb-6 flex items-center">
                <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                Data Akun Anda
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="p-3 bg-gray-50 rounded-lg">
                    <p class="text-sm font-medium text-gray-500">Nama Lengkap</p>
                    <p class="font-semibold text-lg text-gray-800">**{{ $student->name ?? 'Mahasiswa Magang' }}**</p>
                </div>
                <div class="p-3 bg-gray-50 rounded-lg">
                    <p class="text-sm font-medium text-gray-500">NIM/ID Magang</p>
                    <p class="font-semibold text-lg text-gray-800">{{ $student->nim ?? 'NIM0001' }}</p>
                </div>
                <div class="p-3 bg-gray-50 rounded-lg">
                    <p class="text-sm font-medium text-gray-500">Email (Username)</p>
                    <p class="font-semibold text-lg text-gray-800">{{ $student->email ?? 'mahasiswa@poliban.ac.id' }}</p>
                </div>
                <div class="p-3 bg-gray-50 rounded-lg">
                    <p class="text-sm font-medium text-gray-500">Jurusan/Program Studi</p>
                    <p class="font-semibold text-lg text-gray-800">{{ $student->major ?? 'Teknik Informatika' }}</p>
                </div>
            </div>
        </section>

        ---

        <section class="p-6 md:p-8 border-t border-gray-200">
            <h2 class="text-2xl font-bold text-red-600 mb-6 flex items-center">
                <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                Perbarui Data Akun
            </h2>

            <form action="{{ route('student.profile.update') }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT') <div>
                    <label for="name" class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
                    <input type="text" id="name" name="name" value="{{ $student->name ?? 'Mahasiswa Magang' }}" required
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 p-2 border">
                </div>

                <div>
                    <label for="new_password" class="block text-sm font-medium text-gray-700">Password Baru (Kosongkan jika tidak ingin diubah)</label>
                    <input type="password" id="new_password" name="new_password"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 p-2 border">
                </div>

                <div>
                    <label for="new_password_confirmation" class="block text-sm font-medium text-gray-700">Konfirmasi Password Baru</label>
                    <input type="password" id="new_password_confirmation" name="new_password_confirmation"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 p-2 border">
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="px-6 py-2 border border-transparent text-sm font-medium rounded-full text-white bg-red-600 hover:bg-red-700 shadow-lg transition duration-150">
                        Simpan Perubahan Profil
                    </button>
                </div>
            </form>
        </section>

        ---

        <section class="p-6 md:p-8 border-t border-gray-200">
            <h2 class="text-2xl font-bold text-cyan-700 mb-6 flex items-center">
                <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                Detail Periode Magang
            </h2>
            
            <div class="overflow-x-auto shadow-md rounded-lg">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-cyan-100">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-bold text-cyan-800 uppercase tracking-wider">Keterangan</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-cyan-800 uppercase tracking-wider">Nilai</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">Periode Magang</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">**Ganjil 2025/2026**</td>
                        </tr>
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">Tanggal Mulai</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">01 September 2025</td>
                        </tr>
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">Tanggal Selesai</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">28 Februari 2026</td>
                        </tr>
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">Pembimbing Lapangan</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">Bapak/Ibu Dosen X, S.T., M.Kom.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

    </main>

    <footer class="mt-12 p-4 bg-gray-50 text-center text-gray-500 text-sm border-t border-gray-200">
        <p>&copy; 2025 Absensi Magang POLIBAN. Dibuat dengan semangat.</p>
    </footer>

</body>
</html>