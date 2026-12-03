@extends('layouts.teknisi')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-6 space-y-6">

    <!-- HEADER -->
    <div class="flex items-start justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
                🛠️ Laporan Pengaduan Fasilitas Kampus
            </h1>
            <p class="text-sm text-gray-500">
                Sistem Informasi Pengaduan Fasilitas Rusak
            </p>
        </div>

        <span class="text-sm text-gray-400">
            Total {{ count($laporans) }} laporan
        </span>
    </div>

    <!-- FILTER BAR -->
    <div class="bg-white border rounded-xl p-4 shadow-sm flex flex-wrap gap-3 items-center justify-between">
        <div class="flex gap-3">
            <input
                type="text"
                placeholder="🔍 Cari judul / lokasi laporan..."
                class="w-64 px-4 py-2 text-sm border rounded-lg focus:ring-2 focus:ring-blue-500"
            >

            <select
                class="px-4 py-2 text-sm border rounded-lg focus:ring-2 focus:ring-blue-500"
            >
                <option value="">📌 Semua Status</option>
                <option value="Pending">Pending</option>
                <option value="Selesai">Selesai</option>
            </select>
        </div>
    </div>

    <!-- TABLE -->
    <div class="bg-white border rounded-2xl shadow-sm overflow-hidden">
        <table class="min-w-full text-sm">
            <thead class="bg-blue-600 text-white">
                <tr>
                    <th class="px-3 py-3 w-10 text-center">No</th>
                    <th class="px-4 py-3">Laporan</th>
                    <th class="px-4 py-3">Lokasi</th>
                    <th class="px-4 py-3 text-center">Prioritas</th>
                    <th class="px-4 py-3">Tanggal</th>
                    <th class="px-4 py-3 text-center">Status</th>
                    <th class="px-4 py-3 text-center">Aksi</th>
                </tr>
            </thead>

            <tbody class="divide-y">
                @foreach($laporans as $index => $laporan)
                <tr class="hover:bg-blue-50 transition">
                    <!-- NO -->
                    <td class="px-3 py-4 text-center text-gray-600">
                        {{ $index + 1 }}
                    </td>

                    <!-- LAPORAN -->
                    <td class="px-4 py-4">
                        <p class="font-semibold text-gray-800">
                            {{ $laporan->judul }}
                        </p>
                        <p class="text-xs text-gray-500 mt-1 line-clamp-2">
                            {{ $laporan->deskripsi }}
                        </p>
                    </td>

                    <!-- LOKASI -->
                    <td class="px-4 py-4 text-gray-700">
                        📍 {{ ucfirst($laporan->lokasi) }}
                    </td>

                    <!-- PRIORITAS -->
                    <td class="px-4 py-4 text-center">
                        <span class="px-3 py-1 rounded-full text-xs font-semibold
                            {{ $laporan->prioritas == 'Tinggi' ? 'bg-red-100 text-red-700' :
                               ($laporan->prioritas == 'Sedang' ? 'bg-yellow-100 text-yellow-700' :
                               'bg-green-100 text-green-700') }}">
                            {{ $laporan->prioritas }}
                        </span>
                    </td>

                    <!-- TANGGAL -->
                    <td class="px-4 py-4 text-xs text-gray-600">
                        {{ $laporan->created_at->format('d M Y') }} <br>
                        {{ $laporan->created_at->format('H:i') }} WIB
                    </td>

                    <!-- STATUS -->
                    <td class="px-4 py-4 text-center">
                        <span class="px-3 py-1 rounded-full text-xs font-medium
                            {{ $laporan->status == 'Pending'
                                ? 'bg-yellow-100 text-yellow-700'
                                : 'bg-green-100 text-green-700' }}">
                            {{ $laporan->status }}
                        </span>
                    </td>

                    <!-- AKSI -->
                    <td class="px-4 py-4 text-center">
                        <a
                            href="{{ route('teknisi.laporan.edit', $laporan->id) }}"
                            class="inline-flex items-center px-4 py-1.5 text-xs rounded-lg border border-blue-600 text-blue-600 hover:bg-blue-600 hover:text-white transition"
                        >
                            Update
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</div>
@endsection
