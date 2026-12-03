@extends('layouts.app')

@section('title','Laporan Pengaduan')

@section('content')
<div class="max-w-7xl mx-auto mt-8 px-4">
    <h1 class="text-3xl font-bold text-gray-800 mb-6 text-center">
        Laporan Pengaduan Fasilitas
    </h1>

    {{-- ==================== PESAN SUKSES (BIRU MUDA CANTIK) ==================== --}}
@if(session('success'))
    <div 
        id="alert-success"
        class="mb-4 px-4 py-3 rounded-lg bg-blue-100 border-l-4 border-blue-500 text-blue-800 shadow-md"
    >
        <strong>Berhasil!</strong> {{ session('success') }}
    </div>

    {{-- Script fade-out --}}
    <script>
        setTimeout(() => {
            const alert = document.getElementById('alert-success');
            if (alert) {
                alert.style.transition = "opacity 0.7s ease, transform 0.7s ease";
                alert.style.opacity = "0";
                alert.style.transform = "translateY(-5px)";
                setTimeout(() => alert.remove(), 800);
            }
        }, 3000);
    </script>
@endif
{{-- ====================================================================== --}}

    <div class="overflow-x-auto shadow rounded-lg mt-4">
        <table class="min-w-max w-full bg-white border border-gray-200">
            <thead class="bg-blue-600 text-white text-sm uppercase">
                <tr>
                    <th class="py-2 px-4 text-left">#</th>
                    <th class="py-2 px-4 text-left">Judul</th>
                    <th class="py-2 px-4 text-left">Lokasi</th>
                    <th class="py-2 px-4 text-left">Tanggal</th>
                    <th class="py-2 px-4 text-left">No HP</th>
                    <th class="py-2 px-4 text-left">Jenis Fasilitas</th>
                    <th class="py-2 px-4 text-left">Status</th>
                    <th class="py-2 px-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-gray-700 text-sm">
                @forelse($pengaduans as $index => $p)
                <tr class="border-b hover:bg-gray-50">
                    <td class="py-2 px-4">{{ $index + 1 }}</td>
                    <td class="py-2 px-4">{{ $p->judul }}</td>
                    <td class="py-2 px-4">{{ $p->lokasi }}</td>
                    <td class="py-2 px-4">{{ \Carbon\Carbon::parse($p->tanggal)->format('d M Y') }}</td>
                    <td class="py-2 px-4">{{ $p->no_hp }}</td>
                    <td class="py-2 px-4">{{ $p->jenis_fasilitas }}</td>
                    <td class="py-2 px-4">
                        <span class="inline-flex items-center px-2 py-1 text-xs font-semibold rounded-full
                            @if($p->status == 'Selesai') bg-green-100 text-green-800
                            @elseif($p->status == 'Diproses') bg-yellow-100 text-yellow-800
                            @else bg-red-100 text-red-800
                            @endif">
                            @if($p->status == 'Selesai') ✔️
                            @elseif($p->status == 'Pending') ⏳
                            @else ❌
                            @endif
                            <span class="ml-1">{{ $p->status ?? 'Belum Diproses' }}</span>
                        </span>
                    </td>
                    <td class="py-2 px-4 text-center space-x-1">
                        <a href="{{ route('pengaduan.show', $p->id) }}" 
                           class="bg-indigo-500 text-white px-2 py-1 rounded hover:bg-indigo-600 text-xs">Detail</a>

                        <a href="{{ route('pengaduan.edit', $p->id) }}" 
                           class="bg-blue-500 text-white px-2 py-1 rounded hover:bg-blue-600 text-xs">Edit</a>

                        <form action="{{ route('pengaduan.destroy', $p->id) }}" method="POST" class="inline-block"
                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus laporan ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    class="bg-red-500 text-white px-2 py-1 rounded hover:bg-red-600 text-xs">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center py-4 text-gray-400">Belum ada laporan pengaduan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
