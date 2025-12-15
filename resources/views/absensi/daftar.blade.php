@extends('layouts.app')

@section('title', 'Riwayat Absensi | Politeknik Banjarmasin')

@section('content')
<section class="max-w-5xl mx-auto p-8 bg-white rounded-xl shadow-2xl">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-extrabold text-blue-800">Riwayat Absensi Siswa</h1>
        
        <div class="flex space-x-3">
            {{-- Tombol Beranda --}}
            <a href="{{ route('welcome') }}" 
                class="inline-block px-4 py-2 border border-blue-600 text-blue-600 hover:bg-blue-50 font-semibold rounded-lg shadow transition duration-300">
                ← Beranda Utama
            </a>
            
            {{-- Tombol Export PDF --}}
            <a href="{{ route('absensi.exportPdf') }}" 
                class="inline-block px-4 py-2 bg-green-600 hover:bg-green-700 text-white font-semibold rounded-lg shadow transition duration-300">
                Export PDF
            </a>

            {{-- Tombol Absensi Datang --}}
            <a href="{{ route('absensi.datang.form') }}" 
                class="inline-block px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg shadow transition duration-300">
                Absensi Datang
            </a>

            {{-- Tombol Absensi Pulang --}}
            <a href="{{ route('absensi.pulang.form') }}" 
                class="inline-block px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-lg shadow transition duration-300">
                Absensi Pulang
            </a>
        </div>
    </div>

    {{-- Pesan Sukses/Error --}}
    @if(session('success'))
        <div class="mb-6 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg text-center font-medium shadow-sm">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="mb-6 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg text-center font-medium shadow-sm">
            {{ session('error') }}
        </div>
    @endif

    <div class="flex justify-end mb-4">
        {{-- Tautan ke Grafik --}}
        <a href="{{ route('absensi.grafik') }}" class="text-sm text-blue-600 hover:text-blue-800 font-semibold underline">
            Lihat Rekapitulasi Grafik
        </a>
    </div>

    {{-- Tabel Riwayat Absensi --}}
    <div class="overflow-x-auto rounded-lg border border-gray-300">
        <table class="w-full border-collapse shadow-sm">
            <thead>
                <tr class="bg-blue-200 text-blue-900 uppercase text-xs font-bold tracking-wider">
                    <th class="border border-gray-300 px-6 py-3 text-left">Nama</th>
                    <th class="border border-gray-300 px-6 py-3 text-left">Tanggal</th>
                    <th class="border border-gray-300 px-6 py-3 text-center">Waktu Datang</th>
                    <th class="border border-gray-300 px-6 py-3 text-center">Lokasi Datang</th>
                    <th class="border border-gray-300 px-6 py-3 text-center">Waktu Pulang</th>
                    <th class="border border-gray-300 px-6 py-3 text-center">Lokasi Pulang</th>
                    <th class="border border-gray-300 px-6 py-3 text-center">Status</th>
                    <th class="border border-gray-300 px-6 py-3 text-center">Durasi Kerja</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($attendances as $attendance)
                    <tr class="even:bg-gray-50 hover:bg-blue-50 transition-colors duration-200">
                        {{-- Nama --}}
                        <td class="border border-gray-300 px-6 py-3 text-sm text-gray-800">
                            {{ $attendance->student->name ?? 'Siswa Tidak Ditemukan' }}
                        </td>
                        
                        {{-- Tanggal --}}
                        <td class="border border-gray-300 px-6 py-3 text-sm text-gray-800">
                            {{ \Carbon\Carbon::parse($attendance->attendance_date)->format('d-m-Y') }}
                        </td>
                        
                        {{-- Waktu Datang --}}
                        <td class="border border-gray-300 px-6 py-3 text-sm text-center text-gray-800">
                            {{ $attendance->check_in_time ? \Carbon\Carbon::parse($attendance->check_in_time)->format('H:i') : '-' }}
                        </td>
                        
                        {{-- LOKASI DATANG (NEW) --}}
                        <td class="border border-gray-300 px-3 py-3 text-sm text-center text-gray-800">
                            @if ($attendance->check_in_location)
                                @php
                                    // Definisikan variabel di sini
                                    $locationCheckIn = $attendance->check_in_location;
                                    // URL peta yang disarankan
                                    $mapUrlCheckIn = 'https://www.google.com/maps/search/?api=1&query=' . urlencode($locationCheckIn);
                                @endphp
                                <a href="{{ $mapUrlCheckIn }}" 
                                    target="_blank" 
                                    class="text-xs text-blue-600 hover:text-blue-800 font-semibold underline">
                                    Lihat Lokasi
                                </a>
                            @else
                                -
                            @endif
                        </td>
                        
                        {{-- Waktu Pulang --}}
                        <td class="border border-gray-300 px-6 py-3 text-sm text-center text-gray-800">
                            {{ $attendance->check_out_time ? \Carbon\Carbon::parse($attendance->check_out_time)->format('H:i') : '-' }}
                        </td>
                        
                        {{-- LOKASI PULANG (NEW) --}}
                        <td class="border border-gray-300 px-3 py-3 text-sm text-center text-gray-800">
                            @if ($attendance->check_out_location)
                                @php
                                    // Definisikan variabel di sini
                                    $locationCheckOut = $attendance->check_out_location;
                                    // URL peta yang disarankan
                                    $mapUrlCheckOut = 'https://www.google.com/maps/search/?api=1&query=' . urlencode($locationCheckOut);
                                @endphp
                                <a href="{{ $mapUrlCheckOut }}" 
                                    target="_blank" 
                                    class="text-xs text-indigo-600 hover:text-indigo-800 font-semibold underline">
                                    Lihat Lokasi
                                </a>
                            @else
                                -
                            @endif
                        </td>
                        
                        {{-- Status --}}
                        <td class="border border-gray-300 px-6 py-3 text-center">
                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full 
                                @if($attendance->status === 'Hadir') bg-green-100 text-green-800
                                @elseif($attendance->status === 'Izin') bg-yellow-100 text-yellow-800
                                @elseif($attendance->status === 'Sakit') bg-orange-100 text-orange-800
                                @else bg-red-100 text-red-800 @endif">
                                {{ $attendance->status }}
                            </span>
                        </td>
                        
                        {{-- Durasi Kerja --}}
                        <td class="border border-gray-300 px-6 py-3 text-sm text-center text-gray-800 font-semibold">
                            @if ($attendance->check_in_time && $attendance->check_out_time)
                                @php
                                    $checkIn = \Carbon\Carbon::parse($attendance->check_in_time);
                                    $checkOut = \Carbon\Carbon::parse($attendance->check_out_time);
                                    $duration = $checkIn->diff($checkOut);
                                    echo $duration->format('%h jam %i menit');
                                @endphp
                            @else
                                N/A
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center p-6 text-gray-500 italic bg-gray-50">Belum ada data absensi yang tercatat.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    {{-- Tautan Pagination (Pastikan $attendances di-paginate di controller) --}}
    <div class="mt-6 flex justify-center">
        {{ $attendances->links() }}
    </div>

</section>
@endsection