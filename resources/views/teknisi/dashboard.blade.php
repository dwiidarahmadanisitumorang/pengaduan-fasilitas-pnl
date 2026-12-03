@extends('layouts.teknisi')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-6 space-y-6">

    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 tracking-tight flex items-center gap-2">
                🏠 Dashboard Teknisi
            </h1>
            <p class="text-sm text-gray-500">Monitoring Sistem Pengaduan Fasilitas</p>
        </div>

        <div class="flex items-center gap-3 bg-white border border-gray-100 px-4 py-2 rounded-xl shadow-sm">
            <div class="flex items-center gap-2">
                <span class="h-2.5 w-2.5 bg-emerald-500 rounded-full animate-pulse"></span>
                <span class="text-xs font-bold text-gray-600 uppercase tracking-wider">Status: Online</span>
            </div>
            <div class="h-4 w-px bg-gray-200"></div>
            <span class="text-xs text-gray-400 font-medium">{{ now()->format('d M Y') }}</span>
        </div>
    </div>

    <div class="relative overflow-hidden rounded-[2rem] bg-gradient-to-r from-indigo-600 to-violet-700 p-8 text-white shadow-lg shadow-indigo-200/50">
        <div class="relative z-10 md:flex items-center justify-between">
            <div class="space-y-2">
                <p class="text-indigo-100 text-sm font-medium opacity-80 uppercase tracking-widest">Selamat Datang Kembali,</p>
                <h2 class="text-3xl font-extrabold tracking-tight">
                    {{ Auth::guard('teknisi')->user()->name }}
                </h2>
                <p class="text-indigo-50 mt-2 max-w-lg text-sm leading-relaxed opacity-90">
                    Anda memiliki tanggung jawab untuk memproses laporan kerusakan. Pastikan setiap fasilitas kampus kembali berfungsi dengan baik.
                </p>
            </div>
            <div class="hidden md:block">
                <div class="bg-white/10 backdrop-blur-md p-4 rounded-2xl border border-white/20">
                    <p class="text-xs font-bold uppercase tracking-tighter opacity-70">Total Penanganan</p>
                    <p class="text-3xl font-black">{{ $totalLaporan }}</p>
                </div>
            </div>
        </div>

        <div class="absolute -top-12 -right-12 w-64 h-64 bg-white/10 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-12 -left-12 w-48 h-48 bg-indigo-400/20 rounded-full blur-2xl"></div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm flex items-center justify-between group hover:border-indigo-500 transition-all">
            <div class="space-y-1">
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Total Laporan</p>
                <p class="text-3xl font-black text-gray-800">{{ $totalLaporan }}</p>
            </div>
            <div class="h-14 w-14 bg-indigo-50 rounded-2xl flex items-center justify-center text-indigo-600 group-hover:scale-110 transition-transform">
                <span class="text-2xl">📋</span>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm flex items-center justify-between group hover:border-amber-500 transition-all">
            <div class="space-y-1">
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider text-amber-500">Laporan Pending</p>
                <p class="text-3xl font-black text-gray-800">{{ $laporanPending }}</p>
            </div>
            <div class="h-14 w-14 bg-amber-50 rounded-2xl flex items-center justify-center text-amber-600 group-hover:scale-110 transition-transform">
                <span class="text-2xl">⏳</span>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm flex items-center justify-between group hover:border-emerald-500 transition-all">
            <div class="space-y-1">
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider text-emerald-500">Laporan Selesai</p>
                <p class="text-3xl font-black text-gray-800">{{ $laporanSelesai }}</p>
            </div>
            <div class="h-14 w-14 bg-emerald-50 rounded-2xl flex items-center justify-center text-emerald-600 group-hover:scale-110 transition-transform">
                <span class="text-2xl">✅</span>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <div class="flex items-center justify-between mb-8">
                <div>
                    <h3 class="font-bold text-gray-800">📊 Statistik Status Laporan</h3>
                    <p class="text-xs text-gray-400">Perbandingan penyelesaian tugas</p>
                </div>
                <div class="bg-gray-50 px-3 py-1 rounded-lg text-[10px] font-bold text-gray-400 uppercase">Update Realtime</div>
            </div>

            <div class="flex flex-col md:flex-row items-center gap-8">
                <div class="w-full md:w-1/2 flex justify-center">
                    <div class="relative w-48 h-48">
                        <canvas id="statusChart"></canvas>
                    </div>
                </div>
                <div class="w-full md:w-1/2 space-y-4">
                    <div class="p-4 bg-amber-50 rounded-xl border border-amber-100">
                        <div class="flex justify-between text-xs font-bold text-amber-700 uppercase mb-1">
                            <span>Menunggu</span>
                            <span>{{ $totalLaporan > 0 ? round(($laporanPending / $totalLaporan) * 100) : 0 }}%</span>
                        </div>
                        <div class="w-full bg-amber-200 rounded-full h-1.5">
                            <div class="bg-amber-500 h-1.5 rounded-full" style="width: {{ $totalLaporan > 0 ? ($laporanPending / $totalLaporan) * 100 : 0 }}%"></div>
                        </div>
                    </div>
                    <div class="p-4 bg-emerald-50 rounded-xl border border-emerald-100">
                        <div class="flex justify-between text-xs font-bold text-emerald-700 uppercase mb-1">
                            <span>Selesai</span>
                            <span>{{ $totalLaporan > 0 ? round(($laporanSelesai / $totalLaporan) * 100) : 0 }}%</span>
                        </div>
                        <div class="w-full bg-emerald-200 rounded-full h-1.5">
                            <div class="bg-emerald-500 h-1.5 rounded-full" style="width: {{ $totalLaporan > 0 ? ($laporanSelesai / $totalLaporan) * 100 : 0 }}%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-slate-900 rounded-2xl p-6 text-white shadow-xl flex flex-col justify-between">
            <div>
                <h3 class="text-lg font-bold mb-4 flex items-center gap-2">
                    📌 Catatan Teknisi
                </h3>
                <div class="space-y-4">
                    <div class="flex gap-3">
                        <div class="h-6 w-6 rounded-full bg-indigo-500/30 flex items-center justify-center text-xs shrink-0 italic">1</div>
                        <p class="text-xs text-gray-300">Prioritaskan laporan dengan status <span class="text-amber-400 font-bold italic">Pending</span> yang sudah masuk lebih dari 24 jam.</p>
                    </div>
                    <div class="flex gap-3">
                        <div class="h-6 w-6 rounded-full bg-indigo-500/30 flex items-center justify-center text-xs shrink-0 italic">2</div>
                        <p class="text-xs text-gray-300">Wajib memperbarui status ke <span class="text-emerald-400 font-bold italic">Selesai</span> segera setelah fasilitas diperbaiki.</p>
                    </div>
                    <div class="flex gap-3">
                        <div class="h-6 w-6 rounded-full bg-indigo-500/30 flex items-center justify-center text-xs shrink-0 italic">3</div>
                        <p class="text-xs text-gray-300">Laporkan kendala material atau suku cadang kepada <span class="text-indigo-400 font-bold italic">Admin Fasilitas</span>.</p>
                    </div>
                </div>
            </div>
            
            <button class="mt-8 w-full py-3 bg-indigo-600 hover:bg-indigo-500 rounded-xl font-bold text-xs uppercase tracking-widest transition-all">
                Lihat Semua Laporan →
            </button>
        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
new Chart(document.getElementById('statusChart'), {
    type: 'doughnut',
    data: {
        labels: ['Pending', 'Selesai'],
        datasets: [{
            data: [{{ $laporanPending }}, {{ $laporanSelesai }}],
            backgroundColor: ['#FBBF24', '#10B981'],
            borderWidth: 0,
            hoverOffset: 15
        }]
    },
    options: {
        cutout: '80%',
        plugins: {
            legend: {
                display: false
            }
        },
        maintainAspectRatio: false
    }
});
</script>
@endsection