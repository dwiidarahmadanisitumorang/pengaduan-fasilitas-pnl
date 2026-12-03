@extends('layouts.app')

@section('title', 'Dashboard Mahasiswa')

@section('content')
<div class="container mx-auto px-4 py-6">

    <h1 class="text-3xl font-bold mb-6">Selamat datang, {{ Auth::user()->name }}!</h1>

    <!-- Tombol Buat Pengaduan Baru -->
    <div class="mb-6">
        <a href="{{ route('pengaduan.create') }}" 
           class="bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-blue-700 transition">
           Buat Pengaduan Baru
        </a>
    </div>

    <!-- Statistik singkat (opsional) -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
        <div class="bg-blue-600 text-white p-4 rounded-lg shadow-md text-center">
            <h3 class="font-semibold">Total Pengaduan</h3>
            <p class="text-2xl mt-2">{{ Auth::user()->pengaduan->count() }}</p>
        </div>
        <div class="bg-green-600 text-white p-4 rounded-lg shadow-md text-center">
            <h3 class="font-semibold">Sedang Diproses</h3>
            <p class="text-2xl mt-2">{{ Auth::user()->pengaduan->where('status', 'Sedang Diproses')->count() }}</p>
        </div>
        <div class="bg-yellow-500 text-white p-4 rounded-lg shadow-md text-center">
            <h3 class="font-semibold">Selesai</h3>
            <p class="text-2xl mt-2">{{ Auth::user()->pengaduan->where('status', 'Selesai')->count() }}</p>
        </div>
        <div class="bg-gray-500 text-white p-4 rounded-lg shadow-md text-center">
            <h3 class="font-semibold">Belum Diproses</h3>
            <p class="text-2xl mt-2">{{ Auth::user()->pengaduan->where('status', 'Belum Diproses')->count() }}</p>
        </div>
    </div>

    <!-- Daftar Pengaduan Terbaru -->
    <h2 class="text-2xl font-semibold mb-4">Pengaduan Terakhir</h2>
    <div class="overflow-x-auto">
        <table class="table-auto w-full bg-white shadow-md rounded-lg">
            <thead class="bg-gray-800 text-white">
                <tr>
                    <th class="px-4 py-2">No</th>
                    <th class="px-4 py-2">Fasilitas</th>
                    <th class="px-4 py-2">Lokasi</th>
                    <th class="px-4 py-2">Tanggal</th>
                    <th class="px-4 py-2">Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach(Auth::user()->pengaduan->sortByDesc('created_at')->take(5) as $index => $p)
                <tr class="text-center border-b">
                    <td class="px-4 py-2">{{ $index + 1 }}</td>
                    <td class="px-4 py-2">{{ $p->fasilitas ?? '-' }}</td>
                    <td class="px-4 py-2">{{ $p->lokasi ?? '-' }}</td>
                    <td class="px-4 py-2">{{ $p->created_at->format('Y-m-d') }}</td>
                    <td class="px-4 py-2">
                        <span class="px-2 py-1 rounded 
                            @if($p->status == 'Selesai') bg-green-500 text-white
                            @elseif($p->status == 'Sedang Diproses') bg-yellow-500 text-white
                            @else bg-gray-500 text-white
                            @endif">
                            {{ $p->status ?? 'Belum Diproses' }}
                        </span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</div>
@endsection
