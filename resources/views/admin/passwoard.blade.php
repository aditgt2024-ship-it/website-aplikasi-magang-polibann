@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto mt-16 p-6 bg-white rounded-xl shadow-md">
    <h2 class="text-xl font-bold text-gray-700 mb-4">Masukkan Password Admin</h2>

    @if(session('error'))
        <div class="p-3 mb-4 text-red-700 bg-red-100 rounded">
            {{ session('error') }}
        </div>
    @endif
    @if(session('success'))
        <div class="p-3 mb-4 text-green-700 bg-green-100 rounded">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('admin.checkPassword') }}" method="POST">
        @csrf
        <input type="password" name="password" placeholder="Password Admin"
               class="w-full border border-gray-300 rounded-lg px-3 py-2 mb-4 focus:outline-none focus:ring-2 focus:ring-green-400" required>
        <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white font-semibold py-2 rounded-lg transition">Masuk</button>
    </form>
</div>
@endsection
