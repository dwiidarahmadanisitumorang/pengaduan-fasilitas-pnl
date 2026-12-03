@extends('layouts.app')

@section('title','Detail Pengaduan')

@section('content')
<div class="max-w-3xl mx-auto mt-28 mb-10 bg-white shadow-lg rounded-2xl p-6 border border-gray-200">

    <!-- HEADER -->
    <div class="text-center mb-6">
        <img src="https://cdn-icons-png.flaticon.com/512/9131/9131529.png"
             class="w-14 h-14 mx-auto drop-shadow">
        <h2 class="text-2xl font-bold text-blue-700 mt-2">Detail Pengaduan</h2>
        <p class="text-gray-500 text-xs italic">Informasi lengkap laporan Anda.</p>
    </div>

    <!-- FOTO -->
    <div class="mb-6">
        <h3 class="text-lg font-semibold text-gray-700 mb-1">Foto Pengaduan</h3>

        @if($pengaduan->foto)
            <img src="{{ asset('uploads/pengaduan/' . $pengaduan->foto) }}"
                 class="w-full max-h-56 object-contain rounded-xl shadow border bg-gray-100 p-2">
            <p class="text-xs text-gray-600 mt-1">
                Nama File: <span class="font-semibold">{{ $pengaduan->foto }}</span>
            </p>
        @else
            <p class="text-gray-500 italic text-sm">Tidak ada foto dilampirkan.</p>
        @endif
    </div>

    <!-- DETAIL -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 bg-gray-50 p-5 rounded-xl border shadow-inner text-sm">
        <div>
            <p class="font-semibold text-gray-700">Judul:</p>
            <p class="text-gray-900">{{ $pengaduan->judul }}</p>
        </div>
        <div>
            <p class="font-semibold text-gray-700">Lokasi:</p>
            <p class="text-gray-900">{{ $pengaduan->lokasi }}</p>
        </div>
        <div>
            <p class="font-semibold text-gray-700">Tanggal:</p>
            <p class="text-gray-900">{{ \Carbon\Carbon::parse($pengaduan->created_at)->format('d M Y') }}</p>
        </div>
        <div>
            <p class="font-semibold text-gray-700">No HP:</p>
            <p class="text-gray-900">{{ $pengaduan->no_hp }}</p>
        </div>
        <div>
            <p class="font-semibold text-gray-700">Jenis Fasilitas:</p>
            <p class="text-gray-900 capitalize">{{ $pengaduan->jenis_fasilitas }}</p>
        </div>
        <div>
            <p class="font-semibold text-gray-700">Status:</p>
            @if($pengaduan->status == 'Belum Diproses')
                <span class="px-3 py-1 bg-red-100 text-red-600 rounded-lg text-xs font-semibold">
                    Belum Diproses
                </span>
            @else
                <span class="px-3 py-1 bg-green-100 text-green-600 rounded-lg text-xs font-semibold">
                    {{ $pengaduan->status }}
                </span>
            @endif
        </div>
    </div>

    <!-- DESKRIPSI -->
    <div class="mt-6">
        <p class="font-semibold text-gray-700 mb-1">Deskripsi Masalah:</p>
        <div class="bg-white p-4 rounded-xl border shadow-sm text-gray-800 leading-relaxed text-sm">
            {{ $pengaduan->deskripsi }}
        </div>
    </div>

    <!-- ✅ TANGGAPAN ADMIN (TAMBAHAN, AMAN) -->
    @if($pengaduan->tanggapan)
    <div class="mt-6 bg-blue-50 border-l-4 border-blue-600 p-5 rounded-xl shadow">
        <h3 class="font-bold text-blue-700 mb-2 flex items-center gap-2">
            💬 Tanggapan Admin
        </h3>

        <p class="text-gray-800 text-sm leading-relaxed">
            {{ $pengaduan->tanggapan }}
        </p>

        <span class="inline-block mt-3 px-4 py-1 text-xs font-semibold rounded-full
            @if($pengaduan->status == 'Selesai')
                bg-green-200 text-green-800
            @else
                bg-yellow-200 text-yellow-800
            @endif">
            Status: {{ $pengaduan->status }}
        </span>
    </div>
    @endif

    <!-- BUTTONS -->
    <div class="flex justify-between mt-8">
        <a href="{{ route('pengaduan.index') }}"
           class="px-4 py-2 rounded-lg bg-gray-200 text-gray-700 text-sm shadow hover:bg-gray-300 transition">
            Kembali
        </a>

        <div class="flex gap-2">
            <a href="{{ route('pengaduan.edit', $pengaduan->id) }}"
               class="px-4 py-2 rounded-lg bg-blue-600 text-white text-sm shadow hover:bg-blue-700 transition">
                Edit
            </a>

            <form action="{{ route('pengaduan.destroy', $pengaduan->id) }}" method="POST"
                  onsubmit="return confirm('Hapus laporan ini?')">
                @csrf
                @method('DELETE')
                <button class="px-4 py-2 rounded-lg bg-red-600 text-white text-sm shadow hover:bg-red-700 transition">
                    Hapus
                </button>
            </form>
        </div>
    </div>

</div>
@endsection
