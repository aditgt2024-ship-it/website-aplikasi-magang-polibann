<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Pengumuman Baru</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f7f9fc; }
    </style>
</head>
<body class="p-8">

    <div class="max-w-4xl mx-auto bg-white p-8 rounded-xl shadow-2xl border-t-4 border-indigo-500">
        <h1 class="text-3xl font-extrabold mb-4 text-indigo-700 text-center">
            Buat Pengumuman Baru 📣
        </h1>
        <p class="text-center text-gray-600 mb-8">
            Isi formulir di bawah ini untuk memublikasikan pengumuman kepada peserta magang.
        </p>

        <div class="text-left mb-6">
            {{-- Mengarah kembali ke halaman daftar pengumuman --}}
            <a href="{{ route('pengumuman.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-600 transition ease-in-out duration-150 shadow-lg">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Kembali ke Daftar Pengumuman
            </a>
        </div>

        <form action="{{ route('pengumuman.store') }}" method="POST">
            @csrf

            <div class="mb-5">
                <label for="judul" class="block text-sm font-medium text-gray-700 mb-2">Judul Pengumuman</label>
                <input type="text" id="judul" name="judul" value="{{ old('judul') }}" required 
                       class="mt-1 block w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 @error('judul') border-red-500 @enderror" 
                       placeholder="Masukkan judul pengumuman">
                @error('judul')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-5">
                <label for="isi" class="block text-sm font-medium text-gray-700 mb-2">Isi Pengumuman</label>
                <textarea id="isi" name="isi" rows="6" required 
                          class="mt-1 block w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 @error('isi') border-red-500 @enderror" 
                          placeholder="Tuliskan konten pengumuman secara lengkap...">{{ old('isi') }}</textarea>
                @error('isi')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6 flex items-start">
                <div class="flex items-center h-5">
                    <input id="aktif" name="aktif" type="checkbox" value="1" checked 
                           class="focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300 rounded">
                </div>
                <div class="ml-3 text-sm">
                    <label for="aktif" class="font-medium text-gray-700">Aktifkan Pengumuman</label>
                    <p class="text-gray-500">Centang untuk langsung menampilkan pengumuman ini di dashboard peserta magang.</p>
                </div>
            </div>

            <div class="text-right">
                <button type="submit" class="inline-flex justify-center py-3 px-6 border border-transparent shadow-lg text-sm font-bold rounded-lg text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition duration-150">
                    <svg class="w-5 h-5 mr-2 -ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2l-2 2m2-2l2 2m7 5l-2 2m2-2l-2 2m-2-2v2m0-2l-2 2m2-2l2 2m-7-2v2m0-2l-2 2m2-2l2 2m-5-2v2m0-2l-2 2m2-2l2 2m-5 2v2m0-2l-2 2m2-2l2 2"></path></svg>
                    Publikasikan Pengumuman
                </button>
            </div>
        </form>
    </div>
</body>
</html>