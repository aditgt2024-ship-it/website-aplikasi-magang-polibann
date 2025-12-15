<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulir Admin - Kelola Absensi</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f7f9fc; }
        /* Kontainer tabel dengan tinggi maksimum dan scroll agar tidak memenuhi seluruh layar */
        .table-container { max-height: 70vh; overflow-y: auto; border-radius: 0.5rem; }
        .table-container table { table-layout: fixed; width: 100%; }
    </style>
</head>
<body class="p-8">

    <div class="max-w-6xl mx-auto bg-white p-8 rounded-xl shadow-2xl border-t-4 border-green-500" x-data="{ openModal: false, deleteId: null }">
        
        <div class="flex flex-wrap justify-between items-center mb-6 border-b pb-4">
            <a href="{{ url('/') }}" class="inline-flex items-center px-4 py-2 bg-gray-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-600 transition ease-in-out duration-150 shadow-lg mb-2 sm:mb-0">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Kembali ke Beranda
            </a>

            <div class="flex space-x-3 mb-2 sm:mb-0">
                {{-- Tombol untuk beralih ke Pengumuman --}}
                <a href="{{ route('pengumuman.index') }}" class="inline-flex items-center px-4 py-2 bg-purple-600 border border-transparent rounded-md font-semibold text-sm text-white hover:bg-purple-700 transition ease-in-out duration-150 shadow-md">
                    Kelola Pengumuman 📣
                </a>
                {{-- Tombol untuk Kelola Absensi (Halaman Aktif) --}}
                <span class="inline-flex items-center px-4 py-2 bg-green-500 border border-transparent rounded-md font-semibold text-sm text-white cursor-default shadow-md">
                    Kelola Absensi
                </span>
            </div>
        </div>

        <h1 class="text-3xl font-extrabold mb-4 text-green-700 text-center">
            Kelola Data Absensi Magang
        </h1>
        <p class="text-center text-gray-600 mb-8">
            Daftar lengkap absensi untuk edit atau hapus.
        </p>

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                <strong class="font-bold">Sukses!</strong>
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif
        
        <div class="table-container shadow-lg">
            <table class="divide-y divide-gray-200">
                <thead class="bg-gray-50 sticky top-0">
                    <tr>
                        <th class="w-1/12 px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                        <th class="w-2/12 px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                        <th class="w-2/12 px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                        <th class="w-1/12 px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="w-3/12 px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Keterangan</th>
                        <th class="w-2/12 px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    {{-- Pastikan variabel $absensis dikirim dari AdminController --}}
                    @forelse ($absensis as $index => $absensi)
                        <tr>
                            <td class="px-4 py-3 text-sm text-gray-900">{{ $index + 1 }}</td>
                            <td class="px-4 py-3 text-sm font-medium text-gray-900 truncate">{{ $absensi->nama }}</td>
                            <td class="px-4 py-3 text-sm text-gray-500">{{ \Carbon\Carbon::parse($absensi->tanggal)->format('d M Y') }}</td>
                            <td class="px-4 py-3">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                    @if($absensi->status == 'Hadir') bg-green-100 text-green-800
                                    @elseif($absensi->status == 'Izin') bg-yellow-100 text-yellow-800
                                    @elseif($absensi->status == 'Sakit') bg-red-100 text-red-800
                                    @else bg-gray-100 text-gray-800 @endif">
                                    {{ $absensi->status }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-500 truncate">{{ $absensi->keterangan ?? '-' }}</td>
                            <td class="px-4 py-3 text-center text-sm font-medium flex justify-center space-x-2">
                                {{-- Tombol Edit --}}
                                <a href="{{ route('admin.absensi.edit', $absensi->id) }}" title="Edit Data" class="text-indigo-600 hover:text-indigo-900 p-1 rounded-md transition duration-150 hover:bg-indigo-50">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-7-9l7 7m-7-9l-2 2m9 0l-7-7m7 7l-2 2"></path></svg>
                                </a>

                                {{-- Tombol Hapus (Trigger Modal) --}}
                                <button 
                                    @click="openModal = true; deleteId = {{ $absensi->id }}"
                                    title="Hapus Data"
                                    class="text-red-600 hover:text-red-900 p-1 rounded-md transition duration-150 hover:bg-red-50"
                                >
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-gray-500 text-lg bg-gray-50">Tidak ada data absensi yang ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div x-show="openModal" 
             x-transition:enter="ease-out duration-300" 
             x-transition:enter-start="opacity-0" 
             x-transition:enter-end="opacity-100" 
             x-transition:leave="ease-in duration-200" 
             x-transition:leave-start="opacity-100" 
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 bg-gray-600 bg-opacity-75 flex items-center justify-center z-50">
            <div class="bg-white rounded-lg p-6 shadow-2xl max-w-sm w-full transform transition-all" @click.away="openModal = false">
                <h3 class="text-xl font-bold text-gray-900 mb-4 flex items-center text-red-600">
                    <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    Konfirmasi Penghapusan
                </h3>
                <p class="text-sm text-gray-600 mb-6">Anda akan menghapus data absensi dengan ID: <strong x-text="deleteId"></strong>. Tindakan ini **tidak dapat dibatalkan**. Lanjutkan?</p>
                <div class="flex justify-end space-x-3">
                    <button @click="openModal = false" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-200 rounded-md hover:bg-gray-300 transition duration-150">Batal</button>
                    
                    <form :action="`/admin/absensi/${deleteId}`" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-red-600 rounded-md hover:bg-red-700 transition duration-150 shadow-md">Ya, Hapus Data</button>
                    </form>
                </div>
            </div>
        </div>

    </div>
</body>
</html>