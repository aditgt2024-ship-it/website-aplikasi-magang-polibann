<form action="{{ route('absensi.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-3 gap-4">
    @csrf

    {{-- Kolom 1: Nama --}}
    <div>
        <label for="nama" class="block text-sm font-medium text-gray-700">Nama Karyawan</label>
        {{-- Di aplikasi nyata, ini biasanya adalah dropdown yang mengambil data dari tabel Karyawan/Pegawai --}}
        <input type="text" name="nama" id="nama" required class="form-input mt-1 block w-full rounded-md border-gray-300 shadow-sm" placeholder="Masukkan Nama">
    </div>

    {{-- Kolom 2: Tanggal --}}
    <div>
        <label for="tanggal" class="block text-sm font-medium text-gray-700">Tanggal</label>
        <input type="date" name="tanggal" id="tanggal" required 
               value="{{ date('Y-m-d') }}" {{-- Set nilai default ke tanggal hari ini --}}
               class="form-input mt-1 block w-full rounded-md border-gray-300 shadow-sm">
    </div>
    
    {{-- Kolom 3: Status (Menggantikan 'Keterangan') --}}
    {{-- Sesuai dengan ENUM('Hadir', 'Sakit', 'Izin', 'Alpha') --}}
    <div>
        <label for="status" class="block text-sm font-medium text-gray-700">Status Absensi</label>
        <select name="status" id="status" required class="form-select mt-1 block w-full rounded-md border-gray-300 shadow-sm">
            <option value="Hadir">Hadir</option>
            <option value="Sakit">Sakit</option>
            <option value="Izin">Izin</option>
            <option value="Alpha">Alpha</option>
        </select>
    </div>

    {{-- Kolom 4: Waktu (Datang/Pulang) --}}
    {{-- Sesuai dengan ENUM('Datang', 'Pulang') --}}
    <div id="waktu-container">
        <label for="waktu" class="block text-sm font-medium text-gray-700">Jenis Pencatatan</label>
        <select name="waktu" id="waktu" required class="form-select mt-1 block w-full rounded-md border-gray-300 shadow-sm">
            <option value="Datang">Datang (Masuk)</option>
            <option value="Pulang">Pulang (Keluar)</option>
        </select>
    </div>

    {{-- Kolom 5: Kolom Waktu Otomatis --}}
    {{-- Kita akan kirim waktu saat ini, server nanti yang akan memutuskan mengisi jam_datang atau jam_pulang --}}
    <div>
        <label for="current_time_display" class="block text-sm font-medium text-gray-700">Jam Saat Ini</label>
        {{-- Field tersembunyi untuk mengirim waktu ke Controller --}}
        <input type="hidden" name="current_time" id="current_time">
        {{-- Field tampilan untuk melihat waktu --}}
        <p id="current_time_display" class="form-input mt-1 block w-full rounded-md border-gray-300 shadow-sm bg-gray-100 py-2">00:00:00</p>
    </div>

    {{-- Kolom Tombol Simpan --}}
    <div class="md:col-span-3 pt-6 text-right">
        <button type="submit" class="btn btn-blue inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
            Simpan Absensi
        </button>
    </div>
</form>

<script>
    // FUNGSI JAVASCRIPT UNTUK WAKTU OTOMATIS DAN LOGIKA FORM

    const statusSelect = document.getElementById('status');
    const waktuContainer = document.getElementById('waktu-container');
    const waktuSelect = document.getElementById('waktu');
    const currentTimeInput = document.getElementById('current_time');
    const currentTimeDisplay = document.getElementById('current_time_display');

    // 1. Update Waktu Setiap Detik
    function updateTime() {
        const now = new Date();
        // Format jam: HH:mm:ss
        const timeString = now.toTimeString().split(' ')[0]; 
        currentTimeInput.value = timeString;
        currentTimeDisplay.textContent = timeString;
    }

    // Panggil saat halaman dimuat dan atur interval
    updateTime();
    setInterval(updateTime, 1000); 

    // 2. Logika Tampilkan/Sembunyikan Waktu (Datang/Pulang)
    function toggleWaktuField() {
        if (statusSelect.value === 'Hadir') {
            waktuContainer.style.display = 'block'; // Tampilkan
            waktuSelect.setAttribute('required', 'required');
        } else {
            waktuContainer.style.display = 'none'; // Sembunyikan
            waktuSelect.removeAttribute('required');
        }
    }

    // Panggil saat status berubah
    statusSelect.addEventListener('change', toggleWaktuField);

    // Panggil saat halaman pertama kali dimuat
    toggleWaktuField();
</script>