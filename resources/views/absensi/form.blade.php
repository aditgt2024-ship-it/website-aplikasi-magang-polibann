@extends('layouts.app')

@section('title', 'Form Absensi Mahasiswa')

@section('content')
<section class="max-w-xl mx-auto p-8 bg-white rounded-xl shadow-2xl mt-10">
    <div class="mb-8 text-center">
        <h1 class="text-3xl font-extrabold text-blue-800 mb-2">Formulir Absensi Harian</h1>
        <p class="text-gray-600">Politeknik Banjarmasin - Silakan isi data absensi Anda.</p>
    </div>

    @if(session('error'))
        <div class="mb-6 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg text-center font-medium shadow-sm">
            {{ session('error') }}
        </div>
    @endif
    @if(session('success'))
        <div class="mb-6 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg text-center font-medium shadow-sm">
            {{ session('success') }}
        </div>
    @endif

    <!-- Form disesuaikan dengan semua kolom yang dibutuhkan Controller -->
    <form action="{{ route('absensi.submit') }}" method="POST" class="grid grid-cols-1 gap-6">
        @csrf
        
        <!-- Field Nama -->
        <div>
            <label for="nama" class="block text-sm font-medium text-gray-700 mb-1">Nama Mahasiswa/Siswa</label>
            <input 
                type="text" 
                name="nama" 
                id="nama" 
                required 
                placeholder="Masukkan Nama Lengkap"
                value="{{ old('nama') }}"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 transition duration-150" 
            />
            @error('nama')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
        </div>
        
        <!-- Field Tanggal -->
        <div>
            <label for="tanggal" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Absensi</label>
            <input 
                type="date" 
                name="tanggal" 
                id="tanggal" 
                required 
                value="{{ old('tanggal', now()->format('Y-m-d')) }}"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 transition duration-150" 
            />
            @error('tanggal')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
        </div>

        <!-- Field Status (Menggantikan Keterangan) -->
        <div>
            <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status Kehadiran</label>
            <select 
                name="status" 
                id="status" 
                required 
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 transition duration-150"
            >
                <!-- Opsi status sesuai dengan kolom 'status' di database -->
                <option value="Hadir" {{ old('status') == 'Hadir' ? 'selected' : '' }}>Hadir</option>
                <option value="Sakit" {{ old('status') == 'Sakit' ? 'selected' : '' }}>Sakit</option>
                <option value="Izin" {{ old('status') == 'Izin' ? 'selected' : '' }}>Izin</option>
                <option value="Alpha" {{ old('status') == 'Alpha' ? 'selected' : '' }}>Alpha</option>
            </select>
            @error('status')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
        </div>
        
        <!-- Field Jam Masuk & Jam Pulang (Dikelompokkan) -->
        <div id="jam_fields_container" class="grid grid-cols-2 gap-4 transition-all duration-300 ease-in-out">
            <!-- Jam Masuk -->
            <div>
                <label for="jam_masuk" class="block text-sm font-medium text-gray-700 mb-1">Jam Masuk</label>
                <input 
                    type="time" 
                    name="jam_masuk" 
                    id="jam_masuk" 
                    value="{{ old('jam_masuk', now()->format('H:i')) }}"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 transition duration-150" 
                    placeholder="HH:MM"
                />
                <small class="text-gray-500 text-xs">Diperlukan jika Hadir.</small>
                @error('jam_masuk')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
            </div>

            <!-- Jam Pulang -->
            <div>
                <label for="jam_pulang" class="block text-sm font-medium text-gray-700 mb-1">Jam Pulang (Opsional)</label>
                <input 
                    type="time" 
                    name="jam_pulang" 
                    id="jam_pulang" 
                    value="{{ old('jam_pulang') }}"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 transition duration-150" 
                    placeholder="HH:MM"
                />
                <small class="text-gray-500 text-xs">Isi jika ini absen pulang.</small>
                @error('jam_pulang')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
            </div>
        </div>
        
        <div class="flex justify-between items-center mt-4">
            <!-- Tombol Kembali ke Beranda -->
            <a href="{{ route('welcome') }}" 
                class="text-sm text-gray-600 hover:text-blue-600 font-medium transition duration-300">
                &larr; Kembali ke Beranda
            </a>

            <!-- Tombol Simpan -->
            <button 
                type="submit" 
                class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg shadow-lg transition duration-300 transform hover:scale-105"
            >
                Simpan Absensi
            </button>
        </div>
    </form>
</section>

<script>
    // Logika JavaScript untuk mengontrol tampilan jam berdasarkan status
    const statusSelect = document.getElementById('status');
    const jamFieldsContainer = document.getElementById('jam_fields_container');
    const jamMasukInput = document.getElementById('jam_masuk');
    const jamPulangInput = document.getElementById('jam_pulang');

    function toggleJamFields() {
        if (statusSelect.value === 'Hadir') {
            // Tampilkan field jam jika status Hadir
            jamFieldsContainer.style.display = 'grid';
            
            // Atur Jam Masuk agar wajib diisi (walaupun Controller sudah ada validasi)
            jamMasukInput.setAttribute('required', 'required');

        } else {
            // Sembunyikan field jam jika status bukan Hadir (Sakit, Izin, Alpha)
            jamFieldsContainer.style.display = 'none';

            // Hapus atribut required dan kosongkan nilai agar tidak mengganggu validasi Controller
            jamMasukInput.removeAttribute('required');
            jamMasukInput.value = '';
            jamPulangInput.value = '';
        }
    }

    // Panggil fungsi saat ada perubahan pada dropdown status
    statusSelect.addEventListener('change', toggleJamFields);

    // Panggil fungsi saat halaman pertama kali dimuat
    toggleJamFields();
</script>
@endsection
