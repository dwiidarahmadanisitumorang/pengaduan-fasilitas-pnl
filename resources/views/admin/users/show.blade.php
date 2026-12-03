@extends('layouts.admin')

@section('title', 'Detail Pengguna')

@section('content')
<div class="min-h-screen bg-[#F8FAFC] py-12 px-6">
    <div class="max-w-4xl mx-auto">

        {{-- Header --}}
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
            <div>
                <nav class="flex items-center gap-2 text-sm text-slate-500 mb-2 font-medium">
                    <a href="{{ route('admin.users.index') }}" class="hover:text-indigo-600">Pengguna</a>
                    <span>›</span>
                    <span class="text-slate-900 font-bold">Detail Profil</span>
                </nav>
                <h1 class="text-3xl font-extrabold text-slate-900">Detail Pengguna</h1>
            </div>

            <div class="flex gap-3">
                <a href="{{ route('admin.users.index') }}"
                   class="px-5 py-2.5 bg-white border border-slate-200 text-slate-600 rounded-xl font-bold text-sm shadow-sm hover:bg-slate-50">
                    ← Kembali
                </a>
                <a href="{{ route('admin.users.edit', $user->id) }}"
                   class="px-6 py-2.5 bg-indigo-600 text-white rounded-xl font-bold text-sm shadow-md hover:bg-indigo-700">
                    ✏️ Edit Profil
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            {{-- SIDEBAR --}}
            <div class="space-y-6">
                <div class="bg-white rounded-3xl p-8 border shadow-sm text-center">
                    <div class="w-24 h-24 mx-auto bg-indigo-600 rounded-2xl flex items-center justify-center text-white text-3xl font-black mb-4">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                    <h2 class="text-xl font-bold">{{ $user->name }}</h2>
                    <p class="text-sm text-slate-500 mb-4">{{ $user->email }}</p>

                    <span class="inline-block px-4 py-1.5 bg-indigo-50 text-indigo-700 rounded-full text-xs font-bold uppercase">
                        {{ $user->role }}
                    </span>
                </div>

                <div class="bg-white rounded-3xl p-6 border shadow-sm">
                    <h4 class="text-xs font-black text-slate-400 uppercase mb-4 text-center">Informasi Sistem</h4>
                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between">
                            <span class="text-slate-500">Status Akun</span>
                            <span class="text-emerald-600 font-bold">Aktif</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-500">ID Akun</span>
                            <span class="font-mono font-bold">#USR-{{ str_pad($user->id, 4, '0', STR_PAD_LEFT) }}</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- DETAIL --}}
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white rounded-3xl border shadow-sm">
                    <div class="p-6 border-b bg-slate-50 font-bold">
                        Informasi Pribadi
                    </div>

                    <div class="p-8 grid grid-cols-1 md:grid-cols-2 gap-6">

                        {{-- MAHASISWA --}}
                        @if($user->role === 'mahasiswa')
                            <div>
                                <label class="text-xs font-bold text-slate-400">NIM</label>
                                <div class="font-semibold">{{ $user->nim ?? '—' }}</div>
                            </div>
                            <div>
                                <label class="text-xs font-bold text-slate-400">Program Studi</label>
                                <div class="font-semibold capitalize">{{ $user->prodi ?? '—' }}</div>
                            </div>
                            <div class="md:col-span-2">
                                <label class="text-xs font-bold text-slate-400">Jurusan</label>
                                <div class="font-semibold capitalize">{{ $user->jurusan ?? '—' }}</div>
                            </div>

                        {{-- DOSEN / KARYAWAN --}}
                        @elseif(in_array($user->role, ['dosen','karyawan']))
                            <div>
                                <label class="text-xs font-bold text-slate-400">NIP</label>
                                <div class="font-semibold">{{ $user->nip ?? '—' }}</div>
                            </div>
                            <div>
                                <label class="text-xs font-bold text-slate-400">Jabatan</label>
                                <div class="font-semibold capitalize">{{ $user->jabatan ?? '—' }}</div>
                            </div>

                        {{-- TEKNISI --}}
                        @elseif($user->role === 'teknisi')
                            <div class="md:col-span-2">
                                <label class="text-xs font-bold text-slate-400">Keahlian / Bidang Teknis</label>
                                <div class="font-semibold">
                                    {{ $user->keahlian ?? 'Teknisi Umum' }}
                                </div>
                            </div>

                        @endif
                    </div>
                </div>

                <div class="bg-indigo-900 rounded-3xl p-8 text-white shadow-lg">
                    <div class="flex flex-col md:flex-row justify-between gap-6">
                        <div>
                            <p class="text-indigo-200 text-xs font-bold uppercase">Terdaftar Sejak</p>
                            <p class="font-bold">{{ $user->created_at->translatedFormat('d F Y') }}</p>
                        </div>
                        <div>
                            <p class="text-indigo-200 text-xs font-bold uppercase">Update Terakhir</p>
                            <p class="font-bold">{{ $user->updated_at->diffForHumans() }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
