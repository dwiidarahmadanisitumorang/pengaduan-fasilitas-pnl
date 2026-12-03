<!-- resources/views/laporan/index.blade.php -->
@extends('dashboard.topbar')
@extends('dashboard.sidebar')

<div class="ml-64 mt-20 p-6">
    <h2 class="text-2xl font-bold mb-4">Daftar Laporan</h2>

    <table class="min-w-full bg-white shadow rounded">
        <thead class="bg-gray-200">
            <tr>
                <th class="py-2 px-4 text-left">Judul</th>
                <th class="py-2 px-4 text-left">Pengadu</th>
                <th class="py-2 px-4 text-left">Status</th>
                <th class="py-2 px-4 text-left">Tindakan</th>
                <th class="py-2 px-4 text-left">Tanggal</th>
            </tr>
        </thead>
        <tbody>
            @forelse($laporans as $l)
            <tr class="border-b hover:bg-gray-50">
                <td class="py-2 px-4">{{ $l->judul }}</td>
                <td class="py-2 px-4">{{ $l->nama_pengadu }}</td>
                <td class="py-2 px-4">{{ $l->status }}</td>
                <td class="py-2 px-4">{{ $l->tindakan ?? '-' }}</td>
                <td class="py-2 px-4">{{ $l->tanggal }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="py-2 px-4 text-center text-gray-500">Belum ada laporan</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
