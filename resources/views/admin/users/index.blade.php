@extends('layouts.admin')

@section('title','Daftar Pengguna')

@section('content')
<div class="p-6 space-y-6">

    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-gray-800 flex items-center gap-2">
                👥 Daftar Pengguna
            </h1>
            <p class="text-sm text-gray-500 mt-1">
                Kelola pengguna sistem pengaduan
            </p>
        </div>

        <a href="{{ route('admin.users.create') }}"
           class="px-4 py-2 bg-gradient-to-r from-blue-500 to-indigo-500
                  text-white rounded-full shadow hover:from-blue-600 hover:to-indigo-600 transition">
            + Tambah Pengguna
        </a>
    </div>

    <!-- Card Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mt-6">

        @forelse($users as $user)
        <div class="bg-white rounded-xl shadow p-5 flex flex-col justify-between">

            <!-- Header -->
            <div class="flex justify-between items-start">
                <h2 class="text-lg font-semibold text-gray-800">
                    {{ $user->name }}
                </h2>

                @php
                    $roleData = match($user->role) {
                        'admin' => ['red', '🛡️'],
                        'teknisi' => ['yellow', '🧰'],
                        'mahasiswa' => ['blue', '🎓'],
                        'dosen' => ['green', '👨‍🏫'],
                        'karyawan' => ['purple', '👤'],
                        default => ['gray', '❔'],
                    };
                @endphp

                <span class="px-2 py-1 rounded-full text-sm font-semibold
                    bg-{{ $roleData[0] }}-100 text-{{ $roleData[0] }}-700">
                    {{ $roleData[1] }} {{ ucfirst($user->role) }}
                </span>
            </div>

            <!-- Info -->
            <div class="mt-3 text-gray-700 space-y-1">
                <p>
                    <span class="font-semibold">Email:</span> {{ $user->email }}
                </p>

                {{-- MAHASISWA --}}
                @if($user->role === 'mahasiswa')
                    <p><span class="font-semibold">NIM:</span> {{ $user->nim ?? '-' }}</p>
                    <p><span class="font-semibold">Prodi:</span> {{ $user->prodi ?? '-' }}</p>
                    <p><span class="font-semibold">Jurusan:</span> {{ $user->jurusan ?? '-' }}</p>

                {{-- DOSEN & KARYAWAN --}}
                @elseif(in_array($user->role, ['dosen','karyawan']))
                    <p><span class="font-semibold">NIP:</span> {{ $user->nip ?? '-' }}</p>
                    <p><span class="font-semibold">Jabatan:</span> {{ $user->jabatan ?? '-' }}</p>

                {{-- TEKNISI --}}
                @elseif($user->role === 'teknisi')
                    <p>
                        <span class="font-semibold">Keahlian:</span>
                        {{ $user->keahlian ?? 'Teknisi Umum' }}
                    </p>
                @endif
            </div>

            <!-- Actions -->
            <div class="flex justify-end gap-2 mt-4">
                <a href="{{ route('admin.users.show', $user->id) }}"
                   class="px-3 py-1 rounded-lg bg-gray-200 hover:bg-gray-300 transition">
                    👁️ Lihat
                </a>

                <a href="{{ route('admin.users.edit', $user->id) }}"
                   class="px-3 py-1 rounded-lg bg-blue-600 text-white hover:bg-blue-700 transition">
                    ✏️ Edit
                </a>

                <form action="{{ route('admin.users.destroy', $user->id) }}"
                      method="POST"
                      onsubmit="return confirm('Yakin ingin menghapus pengguna ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        class="px-3 py-1 rounded-lg bg-red-600 text-white hover:bg-red-700 transition">
                        🗑️ Hapus
                    </button>
                </form>
            </div>

        </div>
        @empty
            <p class="text-center text-gray-400 col-span-full">
                Belum ada pengguna
            </p>
        @endforelse

    </div>
</div>
@endsection
