<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Absensi Siswa Magang</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@3.3.2/dist/tailwind.min.css" rel="stylesheet" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body class="bg-gray-100 min-h-screen p-6">
    <div class="max-w-4xl mx-auto bg-white p-6 rounded shadow">
        <h1 class="text-2xl font-bold mb-4">Form Absensi</h1>
        <form id="absensi-form" class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
            <div>
                <label for="siswa_id" class="block font-medium mb-1">Pilih Siswa</label>
                <select id="siswa_id" name="siswa_id" class="w-full border rounded px-3 py-2" required>
                    <option value="">-- Pilih Siswa --</option>
                    @foreach($siswas as $siswa)
                        <option value="{{ $siswa->id }}">{{ $siswa->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="tanggal" class="block font-medium mb-1">Tanggal</label>
                <input type="date" id="tanggal" name="tanggal" class="w-full border rounded px-3 py-2" required />
            </div>
            <div>
                <label for="jam_masuk" class="block font-medium mb-1">Jam Masuk</label>
                <input type="time" id="jam_masuk" name="jam_masuk" class="w-full border rounded px-3 py-2" />
            </div>
            <div>
                <label for="jam_pulang" class="block font-medium mb-1">Jam Pulang</label>
                <input type="time" id="jam_pulang" name="jam_pulang" class="w-full border rounded px-3 py-2" />
            </div>
            <div>
                <label for="keterangan" class="block font-medium mb-1">Keterangan</label>
                <select id="keterangan" name="keterangan" class="w-full border rounded px-3 py-2" required>
                    <option value="hadir">Hadir</option>
                    <option value="sakit">Sakit</option>
                    <option value="izin">Izin</option>
                </select>
            </div>
            <div class="flex items-end">
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Simpan</button>
            </div>
        </form>

        <div id="message" class="mb-4 text-sm"></div>

        <h2 class="text-xl font-bold mb-2">Data Absensi</h2>
        <table class="w-full border-collapse border border-gray-300">
            <thead>
                <tr class="bg-gray-200">
                    <th class="border border-gray-300 px-3 py-1">Siswa</th>
                    <th class="border border-gray-300 px-3 py-1">Tanggal</th>
                    <th class="border border-gray-300 px-3 py-1">Jam Masuk</th>
                    <th class="border border-gray-300 px-3 py-1">Jam Pulang</th>
                    <th class="border border-gray-300 px-3 py-1">Keterangan</th>
                </tr>
            </thead>
            <tbody id="absensi-table-body">
                <tr><td colspan="5" class="text-center py-4">Loading data...</td></tr>
            </tbody>
        </table>
    </div>

    <script>
        const form = document.getElementById('absensi-form');
        const messageDiv = document.getElementById('message');
        const tableBody = document.getElementById('absensi-table-body');
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        async function fetchAbsensi() {
            try {
                const res = await fetch('/api/absensis', {
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Authorization': 'Bearer {{ auth()->user()->createToken("api-token")->plainTextToken ?? "" }}'
                    }
                });
                if (!res.ok) throw new Error('Gagal mengambil data');
                const data = await res.json();
                if (data.length === 0) {
                    tableBody.innerHTML = '<tr><td colspan="5" class="text-center py-4">Belum ada data absensi.</td></tr>';
                    return;
                }
                tableBody.innerHTML = data.map(item => `
                    <tr>
                        <td class="border border-gray-300 px-3 py-1">${item.siswa.nama}</td>
                        <td class="border border-gray-300 px-3 py-1">${item.tanggal}</td>
                        <td class="border border-gray-300 px-3 py-1">${item.jam_masuk ?? '-'}</td>
                        <td class="border border-gray-300 px-3 py-1">${item.jam_pulang ?? '-'}</td>
                        <td class="border border-gray-300 px-3 py-1">${item.keterangan.charAt(0).toUpperCase() + item.keterangan.slice(1)}</td>
                    </tr>
                `).join('');
            } catch (error) {
                tableBody.innerHTML = `<tr><td colspan="5" class="text-center py-4 text-red-600">Error: ${error.message}</td></tr>`;
            }
        }

        form.addEventListener('submit', async e => {
            e.preventDefault();
            messageDiv.textContent = '';
            const formData = new FormData(form);
            const data = Object.fromEntries(formData.entries());

            try {
                const res = await fetch('/api/absensis', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                        'Authorization': 'Bearer {{ auth()->user()->createToken("api-token")->plainTextToken ?? "" }}'
                    },
                    body: JSON.stringify(data)
                });
                if (res.status === 422) {
                    const errData = await res.json();
                    messageDiv.textContent = errData.message || 'Validasi gagal.';
                    messageDiv.className = 'text-red-600 mb-4';
                    return;
                }
                if (!res.ok) throw new Error('Gagal menyimpan data');
                messageDiv.textContent = 'Absensi berhasil disimpan.';
                messageDiv.className = 'text-green-600 mb-4';
                form.reset();
                fetchAbsensi();
            } catch (error) {
                messageDiv.textContent = error.message;
                messageDiv.className = 'text-red-600 mb-4';
            }
        });

        fetchAbsensi();
    </script>
</body>
</html>