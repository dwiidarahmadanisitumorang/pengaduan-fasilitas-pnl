@extends('layouts.app')

@section('title','Edit Pengaduan')

@section('content')
<div class="max-w-3xl mx-auto mt-24 mb-12 p-9 bg-white rounded-3xl shadow-2xl border border-gray-100">

    <!-- ALERT BERHASIL UPDATE -->
    @if(session('success'))
        <div class="mb-6 p-4 bg-green-100 border border-green-300 text-green-700 rounded-xl shadow">
            ✅ <span class="font-semibold">{{ session('success') }}</span>
        </div>
    @endif

    <!-- HEADER PREMIUM -->
    <div class="text-center mb-10">
        <div class="flex justify-center">
            <img src="https://cdn-icons-png.flaticon.com/512/992/992651.png" 
                 class="w-16 h-16 mb-3 drop-shadow-md" alt="icon">
        </div>
        <h2 class="text-3xl font-bold text-blue-700 tracking-wide drop-shadow-sm">
            ✏️ Edit Laporan Pengaduan
        </h2>
        <p class="text-gray-500 text-sm mt-1 italic">
            Perbarui data laporan secara mudah, cepat, dan lebih terstruktur.
        </p>
    </div>

    <form action="{{ route('pengaduan.update', $pengaduan->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <!-- FORM PREMIUM -->
        <div class="space-y-6">

            <div>
                <label class="font-semibold text-gray-700">Judul Pengaduan</label>
                <input type="text" name="judul" value="{{ $pengaduan->judul }}"
                    class="w-full p-3 border rounded-xl focus:ring focus:ring-blue-300 shadow-sm bg-gray-50" required>
            </div>

            <div>
                <label class="font-semibold text-gray-700">Nomor HP</label>
                <input type="text" name="no_hp" value="{{ $pengaduan->no_hp }}"
                    class="w-full p-3 border rounded-xl shadow-sm bg-gray-50" required>
            </div>

            <div>
                <label class="font-semibold text-gray-700">Lokasi Fasilitas</label>
                <input type="text" name="lokasi" value="{{ $pengaduan->lokasi }}"
                    class="w-full p-3 border rounded-xl shadow-sm bg-gray-50" required>
            </div>

            <div>
                <label class="font-semibold text-gray-700">Jenis Fasilitas</label>
                <input type="text" name="jenis_fasilitas" value="{{ $pengaduan->jenis_fasilitas }}"
                    class="w-full p-3 border rounded-xl shadow-sm bg-gray-50" required>
            </div>

            <div>
                <label class="font-semibold text-gray-700">Deskripsi Masalah</label>
                <textarea name="deskripsi" rows="4"
                    class="w-full p-3 border rounded-xl shadow-sm bg-gray-50" required>{{ $pengaduan->deskripsi }}</textarea>
            </div>

            @if($pengaduan->foto)
            <div>
                <label class="font-semibold text-gray-700">Foto Lama</label>
                <img src="{{ asset('uploads/pengaduan/' . $pengaduan->foto) }}"
                     class="w-48 h-32 object-cover rounded-xl shadow-md mt-2 border">
                <p class="text-gray-500 text-xs mt-1 italic">Biarkan kosong jika tidak ingin mengganti foto.</p>
            </div>
            @endif

            <div>
                <label class="font-semibold text-gray-700">Ganti Foto (Opsional)</label>
                <input type="file" name="foto" 
                       class="w-full p-3 border rounded-xl shadow-sm bg-gray-50">
            </div>

        </div>

        <!-- BUTTON PREMIUM -->
        <div class="flex justify-between items-center mt-10">

            <a href="{{ route('pengaduan.index') }}"
               class="px-6 py-2.5 rounded-xl border border-gray-300 text-gray-700 bg-gray-100 
                      hover:bg-gray-200 transition shadow-sm flex items-center gap-2 hover:scale-105">
                <img src="https://cdn-icons-png.flaticon.com/512/3114/3114883.png" class="w-4 h-4">
                Kembali
            </a>

            <button type="submit"
                class="px-8 py-3 rounded-xl bg-gradient-to-r from-blue-700 to-blue-500 
                       text-white font-semibold shadow-xl hover:shadow-2xl hover:scale-[1.05] 
                       active:scale-[0.98] transition duration-200 flex items-center gap-3">
                <img src="https://cdn-icons-png.flaticon.com/512/1828/1828765.png" class="w-5 h-5">
                Simpan Pembaruan
            </button>

        </div>
    </form>
</div>
@endsection
