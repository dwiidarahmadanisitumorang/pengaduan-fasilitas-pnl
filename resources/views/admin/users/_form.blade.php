<div class="grid grid-cols-1 gap-4">
    <div>
        <label class="block">Nama</label>
        <input type="text" name="name" value="{{ old('name', $user->name ?? '') }}" class="border px-2 py-1 w-full rounded" required>
    </div>

    <div>
        <label class="block">Email</label>
        <input type="email" name="email" value="{{ old('email', $user->email ?? '') }}" class="border px-2 py-1 w-full rounded" required>
    </div>

    <div>
        <label class="block">Role</label>
        <select name="role" class="border px-2 py-1 w-full rounded" required>
            @php $selectedRole = old('role', $user->role ?? '') @endphp
            <option value="mahasiswa" {{ $selectedRole == 'mahasiswa' ? 'selected' : '' }}>Mahasiswa</option>
            <option value="dosen" {{ $selectedRole == 'dosen' ? 'selected' : '' }}>Dosen</option>
            <option value="karyawan" {{ $selectedRole == 'karyawan' ? 'selected' : '' }}>Karyawan</option>
            <option value="teknisi" {{ $selectedRole == 'teknisi' ? 'selected' : '' }}>Teknisi</option>
        </select>
    </div>

    <div>
        <label class="block">NIM/NIP</label>
        <input type="text" name="nim_nip" value="{{ old('nim_nip', $user->nim_nip ?? '') }}" class="border px-2 py-1 w-full rounded">
    </div>

    <div>
        <label class="block">Prodi/Jabatan</label>
        <input type="text" name="prodi_jabatan" value="{{ old('prodi_jabatan', $user->prodi_jabatan ?? '') }}" class="border px-2 py-1 w-full rounded">
    </div>

    <div>
        <label class="block">Password {{ isset($user) ? '(isi jika ingin ganti)' : '' }}</label>
        <input type="password" name="password" class="border px-2 py-1 w-full rounded" {{ isset($user) ? '' : 'required' }}>
    </div>

    <div>
        <label class="block">Konfirmasi Password</label>
        <input type="password" name="password_confirmation" class="border px-2 py-1 w-full rounded" {{ isset($user) ? '' : 'required' }}>
    </div>
</div>
