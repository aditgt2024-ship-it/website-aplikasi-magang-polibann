<!DOCTYPE html>
<html>
<head>
    <title>Laporan Riwayat Absensi</title>
    <style>
        /* Gaya CSS Sederhana untuk Dompdf */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            font-size: 10pt;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .header h1 {
            margin: 0;
            font-size: 16pt;
            color: #1e3a8a; /* Biru Gelap */
        }
        .header p {
            margin: 5px 0 0;
            font-size: 11pt;
            color: #4b5563;
        }
        .table-container {
            width: 100%;
            margin-top: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 8px 12px;
            text-align: left;
        }
        th {
            background-color: #bfdbfe; /* Biru Muda */
            color: #1e3a8a; /* Biru Gelap */
            text-transform: uppercase;
            font-size: 9pt;
        }
        .status-hadir { background-color: #d1fae5; color: #065f46; padding: 2px 5px; border-radius: 4px; font-weight: bold; }
        .status-izin { background-color: #fef3c7; color: #92400e; padding: 2px 5px; border-radius: 4px; font-weight: bold; }
        .status-sakit { background-color: #fee2e2; color: #991b1b; padding: 2px 5px; border-radius: 4px; font-weight: bold; }
        .status-default { background-color: #fecaca; color: #7f1d1d; padding: 2px 5px; border-radius: 4px; font-weight: bold; }

        /* Menggunakan @page untuk mengatur margin halaman PDF */
        @page {
            margin: 1cm;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>LAPORAN RIWAYAT ABSENSI</h1>
        <p>Politeknik Banjarmasin</p>
        <p>Tanggal Cetak: {{ \Carbon\Carbon::now()->format('d F Y H:i:s') }}</p>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th style="width: 30%;">Nama</th>
                    <th style="width: 15%;">Tanggal</th>
                    <th style="width: 15%;">Jam Masuk</th>
                    <th style="width: 15%;">Jam Pulang</th>
                    <th style="width: 25%; text-align: center;">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($absensi as $item)
                    <tr>
                        <td>{{ $item->nama }}</td>
                        <td>{{ \Carbon\Carbon::parse($item->tanggal)->format('d-m-Y') }}</td>
                        <td>{{ $item->jam_masuk ? \Carbon\Carbon::parse($item->jam_masuk)->format('H:i') : '-' }}</td>
                        <td>{{ $item->jam_pulang ? \Carbon\Carbon::parse($item->jam_pulang)->format('H:i') : '-' }}</td>
                        <td style="text-align: center;">
                            @php
                                $statusClass = '';
                                if ($item->status === 'Hadir') $statusClass = 'status-hadir';
                                elseif ($item->status === 'Izin') $statusClass = 'status-izin';
                                elseif ($item->status === 'Sakit') $statusClass = 'status-sakit';
                                else $statusClass = 'status-default';
                            @endphp
                            <span class="{{ $statusClass }}">{{ $item->status }}</span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align: center; color: #6b7280; font-style: italic;">Tidak ada data absensi untuk dicetak.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</body>
</html>
