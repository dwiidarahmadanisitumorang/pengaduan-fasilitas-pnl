@extends('layouts.admin')

@section('title','Tanggapi Pengaduan')

@section('content')
<div class="p-8 bg-[#f8fafc] min-h-screen font-sans">

    {{-- BREADCRUMB & HEADER --}}
    <div class="mb-8">
        <nav class="flex text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2 gap-2">
            <span>Admin</span>
            <span>/</span>
            <span>Pengaduan</span>
            <span>/</span>
            <span class="text-blue-600">Tanggapi</span>
        </nav>
        <h1 class="text-2xl font-extrabold text-slate-800 tracking-tight">
            ✍️ Respon <span class="text-blue-600">Pengaduan</span>
        </h1>
        <p class="text-slate-500 mt-1 text-xs font-medium">Berikan tindak lanjut dan update status untuk laporan ini.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

        {{-- SISI KIRI: DETAIL LAPORAN --}}
        <div class="lg:col-span-7 space-y-6">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="bg-slate-50/50 px-6 py-4 border-b border-slate-200 flex justify-between items-center">
                    <h2 class="text-[11px] font-black text-slate-500 uppercase tracking-[0.2em]">📄 Ringkasan Insiden</h2>
                    <span class="text-[10px] font-bold px-2 py-1 bg-emerald-50 text-emerald-600 rounded-md border border-emerald-100">LAPORAN MASUK</span>
                </div>
                
                <div class="p-8">
                    <div class="grid grid-cols-2 gap-y-8 gap-x-6">
                        <div class="col-span-2 sm:col-span-1">
                            <p class="text-[10px] font-bold text-slate-400 uppercase mb-1.5 tracking-wider">Judul Fasilitas</p>
                            <p class="text-sm font-bold text-slate-800 lowercase first-letter:uppercase leading-tight">{{ $pengaduan->judul }}</p>
                        </div>
                        <div class="col-span-2 sm:col-span-1">
                            <p class="text-[10px] font-bold text-slate-400 uppercase mb-1.5 tracking-wider">Lokasi Kejadian</p>
                            <p class="text-sm font-semibold text-slate-700 flex items-center gap-2">
                                <span class="flex h-5 w-5 items-center justify-center bg-rose-50 rounded text-[10px]">📍</span> 
                                {{ $pengaduan->lokasi }}
                            </p>
                        </div>
                        <div class="sm:col-span-1 border-t border-slate-50 pt-4">
                            <p class="text-[10px] font-bold text-slate-400 uppercase mb-1.5 tracking-wider">Kontak Pelapor</p>
                            <p class="text-sm font-medium text-slate-600 tracking-wide">{{ $pengaduan->no_hp }}</p>
                        </div>
                        <div class="sm:col-span-1 border-t border-slate-50 pt-4">
                            <p class="text-[10px] font-bold text-slate-400 uppercase mb-1.5 tracking-wider">Waktu Lapor</p>
                            <p class="text-sm font-medium text-slate-600">{{ $pengaduan->created_at->format('d M Y, H:i') }} WIB</p>
                        </div>
                    </div>

                    <div class="mt-10">
                        <p class="text-[10px] font-bold text-slate-400 uppercase mb-3 tracking-wider text-center sm:text-left">Deskripsi Kerusakan</p>
                        <div class="bg-slate-50 rounded-2xl p-6 border border-slate-100 italic text-slate-600 text-sm leading-relaxed relative">
                            <span class="absolute -top-3 left-4 text-4xl text-slate-200 font-serif">“</span>
                            {{ $pengaduan->deskripsi }}
                        </div>
                    </div>

                    @if($pengaduan->foto)
                    <div class="mt-10">
                        <p class="text-[10px] font-bold text-slate-400 uppercase mb-3 tracking-wider">Bukti Visual</p>
                        <div class="relative group cursor-zoom-in overflow-hidden rounded-2xl border border-slate-200 shadow-inner bg-slate-50">
                            <img src="{{ asset('uploads/pengaduan/'.$pengaduan->foto) }}" 
                                 id="fotoPopup"
                                 class="w-full h-64 object-cover transition-all duration-700 group-hover:scale-105 group-hover:brightness-90">
                            <div class="absolute inset-0 bg-black/20 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                <span class="bg-white/90 backdrop-blur px-4 py-2 rounded-full text-[10px] font-bold text-slate-800 shadow-2xl tracking-widest">KLIK UNTUK DETAIL</span>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- SISI KANAN: FORM TANGGAPAN --}}
        <div class="lg:col-span-5">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-xl p-8 sticky top-8">
                <div class="flex items-center gap-4 mb-8">
                    <div class="w-12 h-12 bg-blue-600 rounded-xl flex items-center justify-center shadow-xl shadow-blue-100 ring-4 ring-blue-50">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-lg font-black text-slate-800 leading-none">Tindakan Admin</h2>
                        <p class="text-[10px] text-slate-400 font-bold uppercase mt-1 tracking-tighter">Update status perbaikan</p>
                    </div>
                </div>

                <form action="{{ route('admin.pengaduan.tanggapan.store', $pengaduan->id) }}" method="POST" class="space-y-6">
                    @csrf
                    
                    <div>
                        <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 px-1">Pesan Tanggapan</label>
                        <textarea name="tanggapan" rows="6" required 
                            placeholder="Tuliskan instruksi perbaikan atau pesan untuk pelapor..."
                            class="w-full rounded-2xl border-slate-200 focus:border-blue-500 focus:ring focus:ring-blue-100 text-sm transition-all resize-none shadow-sm p-4">{{ old('tanggapan', $pengaduan->tanggapan) }}</textarea>
                    </div>

                    <div>
                        <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 px-1">Status Progres</label>
                        <div class="relative">
                            <select name="status" class="w-full appearance-none rounded-2xl border-slate-200 focus:border-blue-500 focus:ring focus:ring-blue-100 text-sm font-bold text-slate-700 shadow-sm transition-all py-3.5 px-4">
                                <option value="Pending" {{ $pengaduan->status=='Pending'?'selected':'' }}>⏳ PROSES (PENDING)</option>
                                <option value="Selesai" {{ $pengaduan->status=='Selesai'?'selected':'' }}>✅ BERHASIL (SELESAI)</option>
                            </select>
                        </div>
                    </div>

                    <div class="pt-6 space-y-4">
                        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-2xl shadow-lg shadow-blue-100 transition-all flex items-center justify-center gap-3 transform active:scale-[0.97]">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            <span>Simpan Perubahan</span>
                        </button>
                        
                        <a href="{{ route('admin.pengaduan.index') }}" class="w-full flex items-center justify-center text-slate-400 hover:text-slate-600 font-bold text-[10px] uppercase tracking-[0.2em] transition-colors py-2">
                            × Batalkan Aksi
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- MODAL LIGHTBOX --}}
<div id="lightbox" class="fixed inset-0 bg-slate-900/95 hidden items-center justify-center z-[100] backdrop-blur-md p-6 transition-all duration-300">
    <button id="closeLightbox" class="absolute top-8 right-8 text-white/40 hover:text-white text-4xl font-light transition-colors hover:rotate-90 duration-300">&times;</button>
    <img id="lightboxImg" class="max-h-[80vh] max-w-full rounded-3xl shadow-2xl transform transition-transform duration-500 scale-90">
</div>

<script>
    const foto = document.getElementById('fotoPopup');
    const lightbox = document.getElementById('lightbox');
    const lightboxImg = document.getElementById('lightboxImg');
    const closeBtn = document.getElementById('closeLightbox');

    if(foto){
        foto.onclick = () => {
            lightboxImg.src = foto.src;
            lightbox.classList.remove('hidden');
            lightbox.classList.add('flex');
            setTimeout(() => { 
                lightboxImg.classList.remove('scale-90'); 
                lightboxImg.classList.add('scale-100'); 
            }, 10);
        };
    }

    const hideLightbox = () => {
        lightboxImg.classList.add('scale-90');
        setTimeout(() => {
            lightbox.classList.add('hidden');
            lightbox.classList.remove('flex');
        }, 200);
    };

    closeBtn.onclick = hideLightbox;
    lightbox.onclick = (e) => { if(e.target === lightbox) hideLightbox(); };
</script>
@endsection