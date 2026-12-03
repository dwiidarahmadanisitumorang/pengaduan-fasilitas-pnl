@extends('layouts.auth')

@section('title', 'Register Pengaduan Fasilitas')

@section('content')
<section class="min-h-screen flex items-center justify-center bg-gray-100 px-4 py-10">
    <div class="w-full max-w-md bg-white shadow-xl border border-gray-100 rounded-2xl p-8">

        <div class="text-center mb-8">
            <h1 class="text-2xl font-bold text-gray-800">Register Pengaduan</h1>
            <p class="text-gray-500 text-sm italic mt-1">
                Silakan buat akun baru untuk melanjutkan.
            </p>
        </div>

        @if ($errors->any())
            <div class="bg-red-50 border-l-4 border-red-500 text-red-700 px-4 py-3 rounded-lg mb-6 shadow-sm">
                <p class="text-sm font-medium">{{ $errors->first() }}</p>
            </div>
        @endif

        <form method="POST" action="{{ route('register.submit') }}" autocomplete="off" class="space-y-5">
            @csrf

            <div>
                <label class="block text-gray-700 font-bold text-sm mb-1 ml-1">Nama Lengkap</label>
                <input type="text" name="name" required
                       class="w-full p-3 border border-gray-300 rounded-xl shadow-sm focus:ring-2 focus:ring-blue-400 focus:border-blue-400 outline-none transition-all placeholder:text-gray-400"
                       placeholder="Masukkan nama lengkap">
            </div>

            <div>
                <label class="block text-gray-700 font-bold text-sm mb-1 ml-1">Role / Status</label>
                <select name="role" id="roleSelect" required
                        class="w-full p-3 border border-gray-300 rounded-xl shadow-sm focus:ring-2 focus:ring-blue-400 focus:border-blue-400 outline-none cursor-pointer bg-white transition-all">
                    <option value="" disabled selected>-- Pilih Role --</option>
                    <option value="mahasiswa">Mahasiswa</option>
                    <option value="dosen">Dosen</option>
                    <option value="karyawan">Karyawan</option>
                </select>
            </div>

            <div id="field_nim_nip" class="hidden">
                <label id="label_nim_nip" class="block text-gray-700 font-bold text-sm mb-1 ml-1">NIM / NIP</label>
                <input type="text" name="nim_nip" id="input_nim_nip"
                       class="w-full p-3 border border-gray-300 rounded-xl shadow-sm focus:ring-2 focus:ring-blue-400 focus:border-blue-400 outline-none transition-all"
                       placeholder="">
            </div>

            <div id="field_jurusan" class="hidden">
                <label class="block text-gray-700 font-bold text-sm mb-1 ml-1">Jurusan</label>
                <input type="text" name="jurusan"
                       class="w-full p-3 border border-gray-300 rounded-xl shadow-sm focus:ring-2 focus:ring-blue-400 focus:border-blue-400 outline-none transition-all"
                       placeholder="Contoh: Teknik Elektro">
            </div>

            <div id="field_prodi" class="hidden">
                <label class="block text-gray-700 font-bold text-sm mb-1 ml-1">Prodi</label>
                <input type="text" name="prodi"
                       class="w-full p-3 border border-gray-300 rounded-xl shadow-sm focus:ring-2 focus:ring-blue-400 focus:border-blue-400 outline-none transition-all"
                       placeholder="Contoh: Teknik Informatika">
            </div>

            <div id="field_jabatan" class="hidden">
                <label class="block text-gray-700 font-bold text-sm mb-1 ml-1">Jabatan</label>
                <input type="text" name="jabatan"
                       class="w-full p-3 border border-gray-300 rounded-xl shadow-sm focus:ring-2 focus:ring-blue-400 focus:border-blue-400 outline-none transition-all"
                       placeholder="Contoh: Staff TU / Dosen Tetap">
            </div>

            <div>
                <label class="block text-gray-700 font-bold text-sm mb-1 ml-1">Email</label>
                <input type="email" name="email" required
                       class="w-full p-3 border border-gray-300 rounded-xl shadow-sm focus:ring-2 focus:ring-blue-400 focus:border-blue-400 outline-none transition-all"
                       placeholder="Masukkan email Anda">
            </div>

            <hr class="border-gray-100 my-2">

            <div>
                <label class="block text-gray-700 font-bold text-sm mb-1 ml-1">Password</label>
                <input type="password" name="password" required
                       class="w-full p-3 border border-gray-300 rounded-xl shadow-sm focus:ring-2 focus:ring-blue-400 focus:border-blue-400 outline-none transition-all"
                       placeholder="Masukkan password">
            </div>

            <div>
                <label class="block text-gray-700 font-bold text-sm mb-1 ml-1">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" required
                       class="w-full p-3 border border-gray-300 rounded-xl shadow-sm focus:ring-2 focus:ring-blue-400 focus:border-blue-400 outline-none transition-all"
                       placeholder="Ulangi password">
            </div>

            <button type="submit"
                    class="w-full py-3.5 mt-4 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl shadow-lg shadow-blue-100 transition transform active:scale-[0.98]">
                Daftar Sekarang
            </button>
        </form>

        <p class="text-center text-sm text-gray-600 mt-8">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="text-blue-600 font-bold hover:underline transition">
                Login di sini
            </a>
        </p>
    </div>
</section>

<script>
    document.getElementById('roleSelect').addEventListener('change', function() {
        const role = this.value;
        const fieldNimNip = document.getElementById('field_nim_nip');
        const fieldJurusan = document.getElementById('field_jurusan');
        const fieldProdi = document.getElementById('field_prodi');
        const fieldJabatan = document.getElementById('field_jabatan');
        const labelNimNip = document.getElementById('label_nim_nip');
        const inputNimNip = document.getElementById('input_nim_nip');

        // Reset semua ke hidden dulu
        fieldNimNip.classList.add('hidden');
        fieldJurusan.classList.add('hidden');
        fieldProdi.classList.add('hidden');
        fieldJabatan.classList.add('hidden');

        if (role === 'mahasiswa') {
            fieldNimNip.classList.remove('hidden');
            fieldJurusan.classList.remove('hidden');
            fieldProdi.classList.remove('hidden');
            labelNimNip.innerText = 'NIM';
            inputNimNip.placeholder = 'Masukkan NIM Anda';
        } 
        else if (role === 'dosen' || role === 'karyawan') {
            fieldNimNip.classList.remove('hidden');
            fieldJabatan.classList.remove('hidden');
            labelNimNip.innerText = 'NIP';
            inputNimNip.placeholder = 'Masukkan NIP Anda';
        }
    });
</script>
@endsection