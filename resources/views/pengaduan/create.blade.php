@extends('layouts.app')

@section('title', 'Tambah Pengaduan Fasilitas')

@section('content')
<div class="max-w-4xl mx-auto mt-24 mb-10 bg-white shadow-lg rounded-2xl p-8 border border-gray-200">

    <!-- HEADER -->
    <div class="text-center mb-8">
        <img src="https://cdn-icons-png.flaticon.com/512/9131/9131560.png"
             class="w-14 h-14 mx-auto drop-shadow">
        <h2 class="text-2xl font-bold text-blue-700 mt-2">Tambah Pengaduan Fasilitas</h2>
        <p class="text-gray-500 text-xs italic">Silakan isi data pengaduan dengan jelas.</p>
    </div>

    <form action="{{ route('pengaduan.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <!-- GRID 2 KOLOM -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <!-- Judul -->
            <div>
                <label class="font-semibold text-gray-700">Judul</label>
                <input type="text" name="judul"
                       class="w-full p-3 border rounded-xl mt-1 text-sm focus:ring-2 focus:ring-blue-400"
                       placeholder="Masukkan judul pengaduan">
            </div>

            <!-- No HP -->
            <div>
                <label class="font-semibold text-gray-700">No HP</label>
                <input type="text" name="no_hp"
                       class="w-full p-3 border rounded-xl mt-1 text-sm focus:ring-2 focus:ring-blue-400"
                       placeholder="Masukkan nomor HP">
            </div>

            <!-- Lokasi -->
            <div>
                <label class="font-semibold text-gray-700">Lokasi Fasilitas</label>
                <input type="text" name="lokasi"
                       class="w-full p-3 border rounded-xl mt-1 text-sm focus:ring-2 focus:ring-blue-400"
                       placeholder="Masukkan lokasi fasilitas">
            </div>

            <!-- Jenis -->
            <div>
                <label class="font-semibold text-gray-700">Jenis Fasilitas</label>
                <select id="jenisSelect" name="jenis_fasilitas"
                        class="w-full p-3 border rounded-xl mt-1 bg-white text-sm focus:ring-2 focus:ring-blue-400">
                    <option value="">-- Pilih Jenis Fasilitas --</option>
                    <option value="lampu">Lampu</option>
                    <option value="kipas">Kipas</option>
                    <option value="ac">AC</option>
                    <option value="meja">Meja</option>
                    <option value="kursi">Kursi</option>
                    <option value="komputer">Komputer</option>
                    <option value="lainnya">Lainnya (isi manual)</option>
                </select>
            </div>

        </div>

        <!-- Jenis Lainnya -->
        <div id="jenisLainnyaBox" class="mt-4 hidden">
            <label class="font-semibold text-gray-700">Jenis Fasilitas Lainnya</label>
            <input type="text" name="jenis_fasilitas_lain"
                   class="w-full p-3 border rounded-xl mt-1 text-sm focus:ring-2 focus:ring-blue-400"
                   placeholder="Contoh: Kaca Pecah, Pintu Rusak, Atap Bocor">
        </div>

        <!-- Deskripsi -->
        <div class="mt-6">
            <label class="font-semibold text-gray-700">Deskripsi</label>
            <textarea name="deskripsi" rows="3"
                      class="w-full p-3 border rounded-xl mt-1 text-sm focus:ring-2 focus:ring-blue-400"
                      placeholder="Tuliskan deskripsi masalah fasilitas"></textarea>
        </div>

        <!-- Foto -->
        <div class="mt-4">
            <label class="font-semibold text-gray-700">Foto (Opsional)</label>
            <input type="file" name="foto"
                   class="w-full p-3 border rounded-xl mt-1 bg-gray-50 text-sm cursor-pointer">
        </div>

        <!-- BUTTON -->
        <div class="flex justify-between mt-8">

            <!-- BATAL -->
            <a href="{{ route('pengaduan.index') }}"
                class="px-5 py-2.5 rounded-xl bg-gray-200 text-gray-700 text-sm font-medium shadow
                       hover:bg-gray-300 hover:scale-[1.03] transition flex items-center gap-2">
                <img src="https://cdn-icons-png.flaticon.com/512/1828/1828843.png" class="w-4">
                Batal
            </a>

            <!-- SIMPAN -->
            <button type="submit"
                class="px-5 py-2.5 rounded-xl bg-blue-600 text-white text-sm font-medium shadow
                       hover:bg-blue-700 hover:scale-[1.05] transition flex items-center gap-2">
                <img src="https://cdn-icons-png.flaticon.com/512/992/992651.png" class="w-4">
                Simpan
            </button>

        </div>

    </form>
</div>

<!-- SCRIPT UNTUK INPUT LAINNYA -->
<script>
    const jenisSelect = document.getElementById('jenisSelect');
    const lainnyaBox = document.getElementById('jenisLainnyaBox');

    jenisSelect.addEventListener('change', () => {
        if (jenisSelect.value === 'lainnya') {
            lainnyaBox.classList.remove('hidden');
        } else {
            lainnyaBox.classList.add('hidden');
        }
    });
</script>

@endsection
