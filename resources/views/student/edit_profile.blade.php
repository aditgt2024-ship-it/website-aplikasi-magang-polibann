@extends('layouts.app')

@section('title', 'Edit Profil Siswa')

@section('content')
<div class="container mx-auto mt-8">
    <h1 class="text-2xl font-bold mb-6">Edit Profil</h1>

    @if(session('success'))
        <div class="p-3 bg-green-200 text-green-800 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif
<form action="{{ route('student.update_profile') }}" method="POST">
        @csrf
        @method('PUT')
<form action="{{ route('student.update') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
Sekarang, formulir edit profil Anda seharusnya berfungsi dengan benar dan terhubung ke rute yang tepat!
        <div>
            <label class="block font-semibold">Nama Lengkap</label>
            <input type="text" name="name" value="{{ auth()->user()->name }}" class="w-full border rounded px-3 py-2" required>
        </div>

        <div>
            <label class="block font-semibold">Email</label>
            <input type="email" name="email" value="{{ auth()->user()->email }}" class="w-full border rounded px-3 py-2" required>
        </div>

        <div>
            <label class="block font-semibold">Foto Profil (opsional)</label>
            <input type="file" name="photo" class="w-full border rounded px-3 py-2">
            @if(auth()->user()->photo)
                <p class="mt-2 text-sm">Foto saat ini:</p>
                <img src="{{ asset('uploads/students/' . auth()->user()->photo) }}" width="120" class="mt-1 rounded">
            @endif
        </div>

        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded">
            Simpan Perubahan
        </button>
    </form>
</div>
@endsection
