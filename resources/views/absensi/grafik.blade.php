@extends('layouts.app')

@section('title', 'Grafik Absensi')

@section('content')
<section class="p-8 bg-gray-50 min-h-screen">
    <div class="max-w-4xl mx-auto bg-white p-8 rounded-xl shadow-2xl">
        <h1 class="text-3xl font-extrabold mb-4 text-indigo-700 text-center border-b-4 border-indigo-200 pb-3">
            Analisis Kehadiran Bulanan (Grafik Batang)
        </h1>

        {{-- TOMBOL KEMBALI KE MENU UTAMA --}}
        <div class="text-center mb-6">
            <a href="/" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 active:bg-indigo-800 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150 shadow-lg">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Kembali ke Menu Utama
            </a>
        </div>
        {{-- END TOMBOL --}}

        {{-- Canvas untuk Chart.js --}}
        <div class="p-4 border border-gray-200 rounded-lg shadow-inner" style="height: 500px;">
            <canvas id="absensiChart"></canvas>
        </div>
        
        <p class="mt-8 text-center text-sm text-gray-500">
            Grafik ini menunjukkan total jumlah kehadiran berdasarkan status (`Hadir`, `Izin`, `Sakit`, `Alpha`) per tanggal.
        </p>
    </div>

    {{-- Script Chart.js --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Data yang dikirim dari Controller
        // Contoh: [{ "tanggal": "2025-10-01", "status": "Hadir", "total": 2 }, ...]
        const rawData = @json($data);

        // 1. Ekstraksi Label (Tanggal unik)
        const labels = [...new Set(rawData.map(item => item.tanggal))].sort();
        
        // 2. Tipe Status dan Konfigurasi Warna
        const statusTypes = ['Hadir', 'Izin', 'Sakit', 'Alpha'];
        const statusColors = {
            'Hadir': '#10b981', // Emerald Green
            'Izin': '#f59e0b',  // Amber/Orange
            'Sakit': '#ef4444', // Red
            'Alpha': '#6b7280'  // Gray 
        };

        // 3. Persiapan Dataset
        const datasets = statusTypes.map(status => {
            return {
                label: status,
                // Mencari total count untuk setiap status pada setiap tanggal
                data: labels.map(date => {
                    const record = rawData.find(d => d.tanggal === date && d.status === status);
                    return record ? record.total : 0;
                }),
                backgroundColor: statusColors[status],
                borderColor: statusColors[status],
                borderWidth: 1, 
            };
        });

        // 4. Inisialisasi Chart
        const ctx = document.getElementById('absensiChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar', // TIPE BAR CHART
            data: {
                labels: labels,
                datasets: datasets
            },
            options: {
                responsive: true,
                maintainAspectRatio: false, 
                plugins: {
                    legend: {
                        position: 'top',
                        labels: {
                            usePointStyle: true,
                            padding: 20
                        }
                    },
                    title: {
                        display: true,
                        text: 'Jumlah Status Kehadiran Per Tanggal',
                        font: {
                            size: 16
                        },
                        color: '#374151'
                    },
                    tooltip: {
                        mode: 'index',
                        intersect: false,
                    }
                },
                scales: {
                    x: {
                        stacked: true, // Tumpuk batang untuk melihat total harian
                        title: {
                            display: true,
                            text: 'Tanggal'
                        },
                        ticks: {
                            maxRotation: 45,
                            minRotation: 45 
                        }
                    },
                    y: {
                        stacked: true, // Tumpuk batang pada sumbu Y
                        title: {
                            display: true,
                            text: 'Jumlah Siswa'
                        },
                        beginAtZero: true,
                        ticks: {
                            precision: 0
                        }
                    }
                }
            }
        });
    </script>
</section>
@endsection
