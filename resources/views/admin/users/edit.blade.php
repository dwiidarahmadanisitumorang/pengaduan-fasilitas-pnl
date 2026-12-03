@extends('layouts.admin')

@section('title', 'Edit Pengguna')

@section('content')
<div class="min-h-screen bg-slate-50 py-8 px-4">
    <div class="max-w-3xl mx-auto">

        <a href="{{ route('admin.users.index') }}" class="inline-flex items-center text-sm text-slate-500 hover:text-indigo-600 mb-6">
            ← Kembali ke Daftar Pengguna
        </a>

        <div class="bg-white rounded-xl shadow-sm border overflow-hidden">
            <div class="p-6 border-b">
                <h1 class="text-xl font-bold text-slate-800">Edit Profil Pengguna</h1>
                <p class="text-sm text-slate-500 mt-1">ID Pengguna: #{{ $user->id }}</p>
            </div>

            <form action="{{ route('admin.users.update', $user->id) }}" method="POST" class="p-8 space-y-8">
                @csrf @method('PUT')

                {{-- INFORMASI DASAR --}}
                <div class="space-y-5">
                    <h3 class="text-sm font-semibold text-indigo-600 uppercase">1. Informasi Dasar</h3>

                    <div class="space-y-4">
                        <div>
                            <label class="text-sm font-medium">Nama Lengkap</label>
                            <input type="text" name="name" value="{{ $user->name }}"
                                   class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-500">
                        </div>

                        <div>
                            <label class="text-sm font-medium">Email</label>
                            <input type="email" name="email" value="{{ $user->email }}"
                                   class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-500">
                        </div>
                    </div>
                </div>

                <hr>

                {{-- ROLE --}}
                <div class="space-y-5">
                    <h3 class="text-sm font-semibold text-indigo-600 uppercase">2. Peran & Jabatan</h3>

                    <div>
                        <label class="text-sm font-medium mb-2 block">Role</label>
                        <select name="role" id="roleSelect"
                                class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-500">
                            <option value="mahasiswa" {{ $user->role=='mahasiswa'?'selected':'' }}>Mahasiswa</option>
                            <option value="dosen" {{ $user->role=='dosen'?'selected':'' }}>Dosen</option>
                            <option value="karyawan" {{ $user->role=='karyawan'?'selected':'' }}>Karyawan</option>
                            <option value="teknisi" {{ $user->role=='teknisi'?'selected':'' }}>Teknisi</option>
                            <option value="admin" {{ $user->role=='admin'?'selected':'' }}>Admin</option>
                        </select>
                    </div>

                    {{-- MAHASISWA --}}
                    <div id="mahasiswaFields" class="grid grid-cols-2 gap-4 p-4 bg-indigo-50 rounded-lg">
                        <input type="text" name="nim" placeholder="NIM" value="{{ $user->nim }}"
                               class="px-3 py-2 border rounded">
                        <input type="text" name="prodi" placeholder="Prodi" value="{{ $user->prodi }}"
                               class="px-3 py-2 border rounded">
                    </div>

                    {{-- DOSEN & KARYAWAN --}}
                    <div id="dosenKaryawanFields" class="grid grid-cols-2 gap-4 p-4 bg-slate-100 rounded-lg">
                        <input type="text" name="nip" placeholder="NIP" value="{{ $user->nip }}"
                               class="px-3 py-2 border rounded">
                        <input type="text" name="jabatan" placeholder="Jabatan" value="{{ $user->jabatan }}"
                               class="px-3 py-2 border rounded">
                    </div>

                    {{-- TEKNISI --}}
                    <div id="teknisiFields" class="p-4 bg-amber-50 rounded-lg">
                        <label class="text-xs font-bold text-amber-700 uppercase mb-1 block">
                            Keahlian / Bidang Teknis
                        </label>
                        <input type="text" name="keahlian"
                               value="{{ $user->keahlian }}"
                               placeholder="Contoh: AC, Listrik, Jaringan"
                               class="w-full px-3 py-2 border border-amber-200 rounded focus:ring-2 focus:ring-amber-500">
                    </div>
                </div>

                <hr>

                {{-- KEAMANAN --}}
                <div class="space-y-5">
                    <h3 class="text-sm font-semibold text-rose-600 uppercase">3. Keamanan</h3>

                    <div class="grid grid-cols-2 gap-4">
                        <input type="password" name="password" placeholder="Password baru"
                               class="px-4 py-2 border rounded">
                        <input type="password" name="password_confirmation" placeholder="Konfirmasi password"
                               class="px-4 py-2 border rounded">
                    </div>
                </div>

                <div class="flex justify-end gap-4 pt-6 border-t">
                    <button type="button" onclick="history.back()">Batal</button>
                    <button class="px-6 py-2 bg-indigo-600 text-white rounded font-bold">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    const roleSelect = document.getElementById('roleSelect');
    const mahasiswa = document.getElementById('mahasiswaFields');
    const dosenKaryawan = document.getElementById('dosenKaryawanFields');
    const teknisi = document.getElementById('teknisiFields');

    function updateFields() {
        const role = roleSelect.value;

        mahasiswa.style.display = role === 'mahasiswa' ? 'grid' : 'none';
        dosenKaryawan.style.display = (role === 'dosen' || role === 'karyawan') ? 'grid' : 'none';
        teknisi.style.display = role === 'teknisi' ? 'block' : 'none';
    }

    roleSelect.addEventListener('change', updateFields);
    window.onload = updateFields;
</script>
@endsection
