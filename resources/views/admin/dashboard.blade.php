@extends('admin.layout') <!-- optional layout -->

@section('content')
<div class="container mt-4">
    <h3>Dashboard Admin</h3>
    <p>Selamat datang di area admin.</p>

    <table class="table table-striped mt-3">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($attendances as $attendance)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $attendance->name }}</td>
                <td>{{ $attendance->email }}</td>
                <td>
                    <form action="{{ route('admin.absensi.destroy', $attendance->id) }}" method="POST" onsubmit="return confirm('Yakin hapus?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
