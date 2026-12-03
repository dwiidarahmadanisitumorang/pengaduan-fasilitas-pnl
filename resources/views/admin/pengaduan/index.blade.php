@extends('layouts.admin')

@section('title','Data Pengaduan')

@section('content')
<div class="p-8 bg-[#f8fafc] min-h-screen font-sans">

    <div class="flex flex-col md:flex-row md:items-end justify-between mb-8 gap-4">
        <div>
            <nav class="flex text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2 gap-2">
                <span>Admin</span>
                <span>/</span>
                <span class="text-blue-600">Pengaduan</span>
            </nav>
            <h1 class="text-2xl font-extrabold text-slate-800 tracking-tight">
                Daftar <span class="text-blue-600">Pengaduan</span>
            </h1>
            <p class="text-slate-500 mt-1 text-xs font-medium">
                Kelola laporan kerusakan fasilitas kampus secara efisien.
            </p>
        </div>

        <div class="flex items-center gap-3 bg-white px-4 py-2 rounded-lg border border-slate-200 shadow-sm">
            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Total Laporan:</span>
            <span class="text-sm font-bold text-slate-800">{{ $pengaduans->count() }}</span>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-6 px-4 py-3 bg-emerald-50 border border-emerald-100 text-emerald-700 rounded-xl text-sm flex items-center gap-3 animate-fade-in">
            <span class="flex-shrink-0 w-6 h-6 bg-emerald-100 rounded-full flex items-center justify-center text-xs">✓</span>
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full border-collapse">
                <thead>
                    <tr class="bg-slate-50/50 border-b border-slate-200">
                        <th class="px-6 py-4 text-left text-[10px] font-bold text-slate-500 uppercase tracking-widest">Detail Laporan</th>
                        <th class="px-6 py-4 text-center text-[10px] font-bold text-slate-500 uppercase tracking-widest">Lokasi</th>
                        <th class="px-6 py-4 text-center text-[10px] font-bold text-slate-500 uppercase tracking-widest">Tanggal</th>
                        <th class="px-6 py-4 text-center text-[10px] font-bold text-slate-500 uppercase tracking-widest">Status Verifikasi</th>
                        <th class="px-6 py-4 text-right text-[10px] font-bold text-slate-500 uppercase tracking-widest pr-8">Opsi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                    @foreach($pengaduans as $p)
                    <tr class="hover:bg-slate-50/80 transition-all duration-200 group">
                        
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 bg-slate-100 rounded-lg flex items-center justify-center text-lg group-hover:bg-blue-100 group-hover:text-blue-600 transition-colors">
                                    📋
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-slate-800 group-hover:text-blue-700 transition-colors lowercase first-letter:uppercase">
                                        {{ $p->judul }}
                                    </p>
                                    <p class="text-[10px] text-slate-400 font-medium mt-0.5 uppercase tracking-tighter">Pelapor Terverifikasi</p>
                                </div>
                            </div>
                        </td>

                        <td class="px-6 py-4 text-center">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-md bg-slate-100 text-slate-600 text-[11px] font-bold border border-slate-200 uppercase">
                                📍 {{ $p->lokasi }}
                            </span>
                        </td>

                        <td class="px-6 py-4 text-center">
                            <p class="text-[11px] font-bold text-slate-700">{{ $p->created_at->format('d M Y') }}</p>
                            <p class="text-[9px] text-slate-400 font-semibold uppercase tracking-tighter">{{ $p->created_at->diffForHumans() }}</p>
                        </td>

                        <td class="px-6 py-4 text-center">
                            @php
                                $statusStyle = match($p->status) {
                                    'Belum Diproses' => 'bg-rose-50 text-rose-600 border-rose-100',
                                    'Pending' => 'bg-amber-50 text-amber-600 border-amber-100',
                                    'Selesai' => 'bg-emerald-50 text-emerald-600 border-emerald-100',
                                    default => 'bg-slate-50 text-slate-500 border-slate-200',
                                };
                            @endphp
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider border {{ $statusStyle }}">
                                <span class="w-1.5 h-1.5 rounded-full bg-current mr-2 animate-pulse"></span>
                                {{ $p->status }}
                            </span>
                        </td>

                        <td class="px-6 py-4 text-right pr-8">
                            <div class="flex justify-end gap-2 opacity-50 group-hover:opacity-100 transition-opacity">
                                <a href="{{ route('admin.pengaduan.tanggapan', $p->id) }}" 
                                   class="w-8 h-8 flex items-center justify-center bg-white border border-slate-200 rounded-lg text-blue-600 hover:bg-blue-600 hover:text-white hover:border-blue-600 transition-all shadow-sm"
                                   title="Tanggapi">
                                   <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                </a>

                                <form action="{{ route('admin.pengaduan.destroy', $p->id) }}" method="POST" onsubmit="return confirm('Hapus data ini?')">
                                    @csrf @method('DELETE')
                                    <button class="w-8 h-8 flex items-center justify-center bg-white border border-slate-200 rounded-lg text-rose-500 hover:bg-rose-500 hover:text-white hover:border-rose-500 transition-all shadow-sm">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
    @keyframes fade-in {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-fade-in { animation: fade-in 0.4s ease-out forwards; }
</style>
@endsection