@extends('layouts.app') {{-- Asumsikan Anda punya layout utama dengan navbar, dll. --}}

@section('title', 'Admin - Daftar Absensi')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Daftar Absensi Karyawan</h3>
                    <div class="card-tools">
                        <a href="{{ route('admin.absensi.create') }}" class="btn btn-sm btn-primary">Tambah Absensi</a> {{-- Jika ada fitur create --}}
                    </div>
                </div>
                <div class="card-body">
                    {{-- Flash Messages --}}
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible">
                            {{ session('success') }}
                            <button type="button" class="close" data-dismiss="alert">&times;</button>
                        </div>
                    @endif
                    @if (session('error'))
                        <div class="alert alert-danger alert-dismissible">
                            {{ session('error') }}
                            <button type="button" class="close" data-dismiss="alert">&times;</button>
                        </div>
                    @endif

                    {{-- Tabel Absensi --}}
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nama Karyawan</th>
                                    <th>Tanggal</th>
                                    <th>Status</th>
                                    <th>Jam Masuk</th>
                                    <th>Jam Keluar</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($absensis as $absensi)
                                    <tr>
                                        <td>{{ $absensi->id }}</td>
                                        <td>{{ $absensi->user->name ?? 'N/A' }}</td>
                                        <td>{{ $absensi->tanggal->format('d/m/Y') }}</td>
                                        <td>
                                            <span class="badge badge-{{ $absensi->status == 'hadir' ? 'success' : 'danger' }}">
                                                {{ ucfirst($absensi->status) }}
                                            </span>
                                        </td>
                                        <td>{{ $absensi->jam_masuk ?? '-' }}</td>
                                        <td>{{ $absensi->jam_keluar ?? '-' }}</td>
                                        <td>
                                            {{-- Tombol Detail (bisa modal atau link) --}}
                                            <a href="#" class="btn btn-sm btn-info" data-toggle="modal" data-target="#detailModal{{ $absensi->id }}">Detail</a>
                                            
                                            {{-- Link Edit --}}
                                            <a href="{{ route('admin.absensi.edit', $absensi->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                            
                                            {{-- Form Hapus (dengan konfirmasi JS) --}}
                                            <form action="{{ route('admin.absensi.destroy', $absensi->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Yakin hapus absensi ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>

                                    {{-- Modal Detail (contoh sederhana) --}}
                                    <div class="modal fade" id="detailModal{{ $absensi->id }}" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Detail Absensi ID: {{ $absensi->id }}</h5>
                                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                </div>
                                                <div class="modal-body">
                                                    <p><strong>Nama:</strong> {{ $absensi->user->name ?? 'N/A' }}</p>
                                                    <p><strong>Tanggal:</strong> {{ $absensi->tanggal->format('d/m/Y') }}</p>
                                                    <p><strong>Status:</strong> {{ ucfirst($absensi->status) }}</p>
                                                    <p><strong>Jam Masuk:</strong> {{ $absensi->jam_masuk ?? '-' }}</p>
                                                    <p><strong>Jam Keluar:</strong> {{ $absensi->jam_keluar ?? '-' }}</p>
                                                    {{-- Tambahkan field lain jika ada --}}
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center">Tidak ada data absensi.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- Pagination --}}
                    <div class="d-flex justify-content-center">
                        {{ $absensis->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- CDN Bootstrap JS jika belum di layout (untuk modal dan alert) --}}
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>
@endsection