<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pengumuman</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f7f9fc; }
        .table-container { max-height: 70vh; overflow-y: auto; border-radius: 0.5rem; }
    </style>
</head>
<body class="p-8">

    <div class="max-w-6xl mx-auto bg-white p-8 rounded-xl shadow-2xl border-t-4 border-purple-500" x-data="{ openModal: false, deleteId: null }">

        <h1 class="text-3xl font-extrabold mb-4 text-purple-700 text-center">
            Kelola Daftar Pengumuman 📣
        </h1>
        <p class="text-center text-gray-600 mb-8">
            Daftar lengkap pengumuman. Gunakan tombol 'Buat Baru' untuk menambah pengumuman.
        </p>
        
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                <strong class="font-bold">Sukses!</strong>
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif

        <div class="flex flex-wrap justify-between items-center mb-6 border-b pb-4">
            <a href="{{ url('/') }}" class="inline-flex items-center px-4 py-2 bg-gray-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-600 transition duration-150 shadow-lg mb-2 sm:mb-0">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Kembali ke Beranda
            </a>

            <div class="flex space-x-3 mb-2 sm:mb-0">
                <a href="{{ route('pengumuman.create') }}" class="inline-flex items-center px-6 py-3 bg-indigo-600 border border-transparent rounded-lg font-bold text-white uppercase tracking-wider hover:bg-indigo-700 transition duration-150 shadow-xl">
                    + Buat Pengumuman Baru
                </a>
            </div>
        </div>
        
        <div class="table-container shadow-lg">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50 sticky top-0">
                    <tr>
                        <th class="w-1/12 px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                        <th class="w-3/12 px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Judul</th>
                        <th class="w-4/12 px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Isi Singkat</th>
                        <th class="w-2/12 px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="w-2/12 px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    {{-- Loop data pengumuman yang dikirim dari controller --}}
                    @forelse ($pengumuman as $index => $item)
                        <tr>
                            <td class="px-4 py-3 text-sm text-gray-900">{{ $index + 1 }}</td>
                            <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ $item->judul }}</td>
                            <td class="px-4 py-3 text-sm text-gray-500 truncate">{{ Str::limit($item->isi, 50) }}</td>
                            <td class="px-4 py-3 text-center">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                    @if($item->aktif) bg-green-100 text-green-800
                                    @else bg-red-100 text-red-800 @endif">
                                    {{ $item->aktif ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-center text-sm font-medium flex justify-center space-x-2">
                                
                                {{-- Tombol Edit --}}
                                <a href="{{ route('pengumuman.edit', $item->id) }}" title="Edit Pengumuman" class="text-indigo-600 hover:text-indigo-900 p-1 rounded-md transition duration-150 hover:bg-indigo-50">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                </a>

                                {{-- Tombol Hapus (Trigger Modal) --}}
                                <button 
                                    @click="openModal = true; deleteId = {{ $item->id }}"
                                    title="Hapus Pengumuman"
                                    class="text-red-600 hover:text-red-900 p-1 rounded-md transition duration-150 hover:bg-red-50"
                                >
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-gray-500 text-lg bg-gray-50">Belum ada pengumuman yang dipublikasikan. Silakan buat yang baru.</td>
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
                <p class="text-sm text-gray-600 mb-6">Anda akan menghapus pengumuman ini. Tindakan ini **tidak dapat dibatalkan**. Lanjutkan?</p>
                <div class="flex justify-end space-x-3">
                    <button @click="openModal = false" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-200 rounded-md hover:bg-gray-300 transition duration-150">Batal</button>
                    
                    <form :action="`/pengumuman/${deleteId}`" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-red-600 rounded-md hover:bg-red-700 transition duration-150 shadow-md">Ya, Hapus</button>
                    </form>
                </div>
            </div>
        </div>

    </div>
</body>
</html>