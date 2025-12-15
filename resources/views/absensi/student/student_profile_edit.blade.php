<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil Siswa Magang</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #fff7ed, #fef3c7); /* Latar belakang Edit: Lebih hangat (Kuning Muda) */
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            padding-top: 50px;
        }
        .profile-card {
            background: white;
            border-radius: 1.5rem;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
            max-width: 90%;
            width: 600px; /* Lebih lebar untuk formulir */
            padding: 40px;
            border-top: 6px solid #f97316; /* Garis Oranye di atas */
        }
        .form-group label {
            font-weight: 600;
            color: #4b5563; /* Abu-abu sedang */
            margin-bottom: 5px;
            display: block;
        }
        .form-control {
            width: 100%;
            padding: 10px 15px;
            border-radius: 0.75rem;
            border: 1px solid #d1d5db;
            transition: all 0.2s;
            background-color: #f9fafb;
        }
        .form-control:focus {
            border-color: #f97316;
            box-shadow: 0 0 0 3px rgba(249, 115, 22, 0.2);
            outline: none;
            background-color: white;
        }
    </style>
</head>
<body>

    <form class="profile-card" method="POST" action="[URL_UPDATE_PROFIL_SISWA]">
        <!-- Area Foto Profil -->
        <div class="mb-8 flex flex-col items-center">
            <!-- Ganti URL ini dengan foto profil siswa yang sebenarnya jika sudah ada -->
            <img 
                src="https://placehold.co/150x150/fcd34d/78350f?text=FOTO+SISWA" 
                alt="Foto Siswa" 
                class="w-36 h-36 rounded-full object-cover ring-4 ring-orange-400 ring-offset-4 shadow-lg cursor-pointer transition hover:opacity-80"
                onclick="document.getElementById('file-upload').click();"
            />
            <button type="button" onclick="document.getElementById('file-upload').click();" class="mt-3 text-sm text-orange-600 hover:text-orange-800 font-medium">
                Ubah Foto Profil
            </button>
            <input type="file" id="file-upload" class="hidden" accept="image/*">
            <h1 class="text-3xl font-extrabold text-orange-700 mt-4">Edit Profil</h1>
            <p class="text-gray-500 font-semibold">Perbarui data diri Anda dengan teliti.</p>
        </div>

        <!-- Area Detail Informasi (Formulir) -->
        <div class="text-left space-y-5">
            
            <!-- NISN (Biasanya tidak boleh diubah, jadi readonly) -->
            <div class="form-group">
                <label for="nisn">Nomor Induk Siswa Nasional (NISN)</label>
                <!-- Gunakan {{ $siswa->nisn }} untuk mengisi nilai dari database di Laravel -->
                <input type="text" id="nisn" name="nisn" value="0098765432" class="form-control bg-gray-100 cursor-not-allowed" readonly />
            </div>

            <!-- Nama Lengkap -->
            <div class="form-group">
                <label for="nama">Nama Lengkap</label>
                <input type="text" id="nama" name="nama" value="Budi Santoso" class="form-control" required />
            </div>

            <!-- Asal Sekolah -->
            <div class="form-group">
                <label for="sekolah">Asal Sekolah</label>
                <input type="text" id="sekolah" name="sekolah" value="SMK Negeri 1 Bandung" class="form-control" required />
            </div>
            
            <!-- Jurusan/Program Studi -->
            <div class="form-group">
                <label for="jurusan">Jurusan/Program Studi</label>
                <input type="text" id="jurusan" name="jurusan" value="Teknik Komputer" class="form-control" />
            </div>

            <!-- Pembimbing Lapangan -->
            <div class="form-group">
                <label for="pembimbing">Pembimbing Lapangan</label>
                <!-- Gunakan select jika pembimbingnya dipilih dari daftar yang sudah ada -->
                <select id="pembimbing" name="pembimbing" class="form-control">
                    <option value="rina" selected>Ibu Rina, S.T. (Terpilih)</option>
                    <option value="tono">Bapak Tono, M.Kom.</option>
                    <option value="andi">Bapak Andi, S.E.</option>
                </select>
            </div>

        </div>

        <!-- Tombol Aksi -->
        <div class="mt-10 flex justify-end space-x-4">
            <!-- Tombol Batal akan kembali ke halaman profil (tampilan) -->
            <a href="[URL_PROFIL_SISWA]" class="px-5 py-2.5 text-sm font-medium rounded-xl text-gray-700 bg-gray-200 hover:bg-gray-300 transition duration-150 ease-in-out">
                Batal
            </a>
            
            <!-- Tombol Simpan akan mengirimkan data formulir -->
            <button type="submit" class="px-5 py-2.5 text-sm font-medium rounded-xl shadow-lg text-white bg-orange-600 hover:bg-orange-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500 transition duration-150 ease-in-out">
                Simpan Perubahan
            </button>
        </div>
    </form>

</body>
</html>
