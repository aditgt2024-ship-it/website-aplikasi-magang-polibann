
@extends('layouts.app')

@section('content')
<h2>Form Absen</h2>

@if(session('success'))
    <div>{{ session('success') }}</div>
@endif

<form method="POST" action="{{ route('absen.store') }}">
    @csrf
    <label>Jam Masuk:</label>
    <input type="time" name="jam_masuk" required><br>

    <label>Jam Keluar:</label>
    <input type="time" name="jam_keluar"><br>
                            
    <label>Keterangan:</label>
    <input type="text" name="keterangan"><br>

    <button type="submit">Absen</button>
</form>
@endsection
