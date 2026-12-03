@extends('layouts.admin')

@section('title', 'Laporan Pengaduan Selesai')

@section('content')
<div class="p-8 bg-[#f4f7fe] min-h-screen font-sans">

    {{-- HEADER SECTION --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between mb-8 gap-4">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 bg-blue-600 rounded-xl shadow-lg shadow-blue-200 flex items-center justify-center text-white">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
            </div>
            <div>
                <h1 class="text-xl font-black text-[#1B2559] tracking-tight">Laporan Pengaduan</h1>
                <p class="text-[#A3AED0] text-[11px] font-bold uppercase tracking-wider">Arsip otomatis pengaduan status <span class="text-green-500">diselesaikan</span></p>
            </div>
        </div>
        
        <a href="{{ route('admin.laporan.print') }}"
   target="_blank"
   class="no-print flex items-center gap-2 bg-white border border-slate-200
          text-slate-700 px-5 py-2.5 rounded-xl text-[11px] font-black
          shadow-sm hover:bg-slate-50 transition-all">
    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
    </svg>
    CETAK LAPORAN
</a>

        </button>
    </div>

    {{-- TABEL LAPORAN --}}
    <div class="bg-white rounded-[1.5rem] shadow-sm border border-slate-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="border-b border-slate-50">
                        <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-[0.15em]">Detail Pengaduan</th>
                        <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-[0.15em]">Informasi Pengadu</th>
                        <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-[0.15em] text-center">Status</th>
                        <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-[0.15em] text-right">Tanggal Selesai</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($laporans as $laporan)
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        {{-- Kolom 1: Masalah & Lokasi --}}
                        <td class="px-6 py-5">
                            <div class="flex items-center gap-4">
                                <div class="w-9 h-9 bg-blue-50 rounded-lg flex items-center justify-center text-blue-500">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                                </div>
                                <div>
                                    <p class="text-[13px] font-bold text-slate-800 capitalize leading-tight">{{ $laporan->judul }}</p>
                                    <p class="text-[11px] text-slate-400 font-medium flex items-center gap-1 mt-0.5">
                                        <span class="text-rose-400">📍</span> {{ $laporan->lokasi }}
                                    </p>
                                </div>
                            </div>
                        </td>

                        {{-- Kolom 2: Nama Pengadu --}}
                        <td class="px-6 py-5">
    <div class="flex flex-col">
        <span class="text-[13px] font-bold text-slate-700">
            {{ data_get($laporan, 'pengaduan.user.name', 'Pengguna Tidak Diketahui') }}
        </span>
        <span class="text-[10px] text-slate-400 italic">
            {{ data_get($laporan, 'pengaduan.user.jabatan', 'Pengguna Terverifikasi') }}
        </span>
    </div>
</td>


                        {{-- Kolom 3: Status Badge --}}
                        <td class="px-6 py-5 text-center">
                            <span class="inline-flex items-center gap-1.5 bg-emerald-50 text-emerald-600 px-3 py-1 rounded-full text-[9px] font-black uppercase tracking-tighter border border-emerald-100">
                                <span class="w-1 h-1 bg-emerald-500 rounded-full animate-pulse"></span>
                                Selesai
                            </span>
                        </td>

                        {{-- Kolom 4: Waktu --}}
                        <td class="px-6 py-5 text-right">
                            <div class="flex flex-col">
                                <span class="text-[12px] font-bold text-slate-700">{{ \Carbon\Carbon::parse($laporan->tanggal)->format('d M Y') }}</span>
                                <span class="text-[9px] font-bold text-slate-400 uppercase tracking-tighter">{{ \Carbon\Carbon::parse($laporan->tanggal)->diffForHumans() }}</span>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="py-20 text-center">
                            <p class="text-slate-400 font-medium text-sm italic">Belum ada arsip laporan selesai.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- MINI STATS --}}
    <div class="mt-6 flex justify-end">
        <div class="bg-white px-6 py-3 rounded-2xl border border-slate-100 shadow-sm inline-flex items-center gap-3">
            <span class="text-[11px] font-black text-slate-400 uppercase tracking-widest">Total Record:</span>
            <span class="text-sm font-black text-blue-600">{{ $laporans->count() }}</span>
        </div>
    </div>

</div>

<style>
    @media print {
        .no-print { display: none !important; }
        .p-8 { padding: 0 !important; }
        body { background-color: white !important; }
        .bg-[#f4f7fe] { background-color: white !important; }
        .shadow-sm, .shadow-lg { shadow: none !important; }
    }
</style>
@endsection