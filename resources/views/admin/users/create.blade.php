@extends('layouts.admin')

@section('title', 'Tambah Pengguna')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Tambah Pengguna Baru</h1>
            <p class="text-gray-600 text-sm">Silakan isi formulir di bawah ini untuk mendaftarkan akun baru.</p>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <form action="{{ route('admin.users.store') }}" method="POST" class="p-8">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Lengkap</label>
                        <input type="text" name="name" value="{{ old('name') }}" placeholder="Contoh: John Doe"
                               class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition duration-200">
                        @error('name')<p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Alamat Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" placeholder="john@example.com"
                               class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition duration-200">
                        @error('email')<p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Peran (Role)</label>
                        <select name="role" id="roleSelect"
                                class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-blue-500 outline-none bg-white transition duration-200 cursor-pointer">
                            <option value="mahasiswa" {{ old('role')=='mahasiswa' ? 'selected' : '' }}>Mahasiswa</option>
                            <option value="dosen" {{ old('role')=='dosen' ? 'selected' : '' }}>Dosen</option>
                            <option value="karyawan" {{ old('role')=='karyawan' ? 'selected' : '' }}>Karyawan</option>
                            <option value="teknisi" {{ old('role')=='teknisi' ? 'selected' : '' }}>Teknisi</option>
                            <option value="admin" {{ old('role')=='admin' ? 'selected' : '' }}>Admin</option>
                        </select>
                        @error('role')<p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p>@enderror
                    </div>
                </div>

                <hr class="my-8 border-gray-100">

                <div id="mahasiswaFields" class="{{ old('role') != 'mahasiswa' && old('role') != '' ? 'hidden' : '' }} space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">NIM</label>
                            <input type="text" name="nim" value="{{ old('nim') }}" 
                                   class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Program Studi</label>
                            <input type="text" name="prodi" value="{{ old('prodi') }}" 
                                   class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Jurusan</label>
                            <input type="text" name="jurusan" value="{{ old('jurusan') }}" 
                                   class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 outline-none">
                        </div>
                    </div>
                </div>

                <div id="dosenKaryawanFields" class="{{ !in_array(old('role'), ['dosen','karyawan']) ? 'hidden' : '' }} space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">NIP</label>
                            <input type="text" name="nip" value="{{ old('nip') }}" 
                                   class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Jabatan</label>
                            <input type="text" name="jabatan" value="{{ old('jabatan') }}" 
                                   class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 outline-none">
                        </div>
                    </div>
                </div>

                <hr class="my-8 border-gray-100">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Password</label>
                        <input type="password" name="password" 
                               class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 outline-none transition duration-200">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" 
                               class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 outline-none transition duration-200">
                    </div>
                </div>

                <div class="mt-10 flex justify-end gap-3 border-t pt-6">
                    <a href="{{ route('admin.users.index') }}" 
                       class="px-6 py-2.5 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50 font-medium transition duration-200">
                        Batal
                    </a>
                    <button type="submit" 
                            class="px-8 py-2.5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-bold shadow-md shadow-blue-200 transition duration-200 transform active:scale-95">
                        Simpan Data
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    const roleSelect = document.getElementById('roleSelect');
    const mahasiswaFields = document.getElementById('mahasiswaFields');
    const dosenKaryawanFields = document.getElementById('dosenKaryawanFields');

    roleSelect.addEventListener('change', () => {
        const role = roleSelect.value;
        mahasiswaFields.classList.toggle('hidden', role !== 'mahasiswa');
        dosenKaryawanFields.classList.toggle('hidden', !['dosen','karyawan'].includes(role));
    });
</script>
@endsection