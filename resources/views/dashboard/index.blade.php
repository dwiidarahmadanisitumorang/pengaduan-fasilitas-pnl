@extends('layouts.app')

@section('title', 'Dashboard Pengaduan Fasilitas')

@section('content')

<div class="flex">

    {{-- SIDEBAR --}}
    <aside class="w-64 bg-blue-700 min-h-screen text-white p-6">
        <h2 class="text-2xl font-bold mb-6">Dashboard</h2>

        <ul class="space-y-3">
            <li><a href="/dashboard" class="block hover:underline">🏠 Dashboard</a></li>

            <li><a href="/home" class="block hover:underline">🏢 Gedung</a></li>

            <li><a href="/pengaduan" class="block hover:underline">📢 Pengaduan</a></li>

            <li><a href="/laporan" class="block hover:underline">📄 Laporan</a></li>
        </ul>
    </aside>

    {{-- MAIN CONTENT --}}
    <div class="flex-1 p-8 bg-gray-100">

        <h1 class="text-3xl font-bold mb-6">Dashboard Pengaduan Fasilitas</h1>

        {{-- STATISTICS CARD --}}
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-10">

            <div class="bg-white p-6 rounded shadow text-center">
                <h3 class="font-semibold">Total Pengaduan</h3>
                <p class="text-3xl font-bold">{{ $totalPengaduan }}</p>
            </div>

            <div class="bg-white p-6 rounded shadow text-center">
                <h3 class="font-semibold">Total Laporan</h3>
                <p class="text-3xl font-bold">{{ $totalLaporan }}</p>
            </div>

            <div class="bg-white p-6 rounded shadow text-center">
                <h3 class="font-semibold">Total Pengguna</h3>
                <p class="text-3xl font-bold">{{ $totalPengguna }}</p>
            </div>

            <div class="bg-white p-6 rounded shadow text-center">
                <h3 class="font-semibold">Total Teknisi</h3>
                <p class="text-3xl font-bold">{{ $totalTeknisi }}</p>
            </div>
        </div>

        {{-- TABLE PENGADUAN TERBARU --}}
        <div class="bg-white rounded shadow p-6">
            <h2 class="text-xl font-bold mb-4">Pengaduan Terbaru</h2>

            <table class="w-full border">
                <thead>
                    <tr class="bg-gray-200 text-left">
                        <th class="p-2">Judul</th>
                        <th class="p-2">Pengadu</th>
                        <th class="p-2">Status</th>
                        <th class="p-2">Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pengaduanTerbaru as $p)
                        <tr class="border-t">
                            <td class="p-2">{{ $p->judul }}</td>
                            <td class="p-2">{{ $p->nama_pengadu }}</td>
                            <td class="p-2">{{ $p->status }}</td>
                            <td class="p-2">{{ $p->created_at }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    </div>
</div>

@endsection
