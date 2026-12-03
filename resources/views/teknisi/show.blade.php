@extends('layouts.teknisi')

@section('title', 'Detail Teknisi')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-6">

    <h1 class="text-2xl font-bold text-gray-900 mb-6 flex items-center gap-2">
        🛠️ Detail Teknisi
    </h1>

    <div class="bg-white rounded-2xl shadow-lg p-6 space-y-4 hover:shadow-2xl transition">
        <div class="flex items-center gap-2">
            <span class="text-gray-500">👤</span>
            <div>
                <p class="text-gray-600 font-semibold">Nama</p>
                <p class="text-gray-800">{{ $teknisi->name }}</p>
            </div>
        </div>

        <div class="flex items-center gap-2">
            <span class="text-gray-500">📧</span>
            <div>
                <p class="text-gray-600 font-semibold">Email</p>
                <p class="text-gray-800">{{ $teknisi->email }}</p>
            </div>
        </div>

        <div class="flex items-center gap-2">
            <span class="text-gray-500">📞</span>
            <div>
                <p class="text-gray-600 font-semibold">No HP</p>
                <p class="text-gray-800">{{ $teknisi->no_hp ?? '-' }}</p>
            </div>
        </div>

        <div class="flex items-center gap-2">
            <span class="text-gray-500">🛠️</span>
            <div>
                <p class="text-gray-600 font-semibold">Role</p>
                <p class="text-gray-800">Teknisi</p>
            </div>
        </div>

        <div class="pt-4">
            <a href="{{ route('teknisi.index') }}"
               class="inline-block bg-blue-600 text-white px-5 py-2 rounded-xl hover:bg-blue-700 transition transform hover:scale-105">
               ← Kembali
            </a>
        </div>
    </div>
</div>
@endsection
