@extends('layouts.admin')

@section('title','Dashboard Admin')

@section('content')
<div class="p-4 bg-gray-50 min-h-screen">
    
    {{-- HEADER: Lebih Ringkas --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between mb-4 gap-2">
        <div>
            <h1 class="text-xl font-bold text-gray-800">🏠 Dashboard Admin</h1>
            <p class="text-xs text-gray-500">Monitoring Sistem Pengaduan</p>
        </div>
        <div class="bg-white px-3 py-1 rounded-lg shadow-sm border text-xs font-semibold text-gray-600">
            📅 2026
        </div>
    </div>

    {{-- STATISTIK UTAMA: Dibuat Lebih Kecil & Sejajar --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-4">
        @php
            $stats = [
                ['label' => 'Total', 'val' => $totalPengaduan, 'color' => 'blue', 'icon' => '📋'],
                ['label' => 'Pending', 'val' => $totalPending, 'color' => 'yellow', 'icon' => '⏳'],
                ['label' => 'Selesai', 'val' => $totalSelesai, 'color' => 'green', 'icon' => '✅'],
                ['label' => 'Teknisi', 'val' => $totalTeknisi, 'color' => 'purple', 'icon' => '🔧'],
            ];
        @endphp
        @foreach($stats as $s)
        <div class="bg-white p-3 rounded-xl border border-gray-100 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-[10px] uppercase tracking-wider text-gray-400 font-bold">{{ $s['label'] }}</p>
                <h2 class="text-lg font-bold text-gray-800">{{ $s['val'] }}</h2>
            </div>
            <div class="text-xl opacity-80">{{ $s['icon'] }}</div>
        </div>
        @endforeach
    </div>

    {{-- GRUP TENGAH: Grafik & Pengaduan Terbaru --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
        
        {{-- GRAFIK BATANG: Dibuat Proporsional --}}
        <div class="lg:col-span-2 bg-white p-4 rounded-xl shadow-sm border">
            <h3 class="text-sm font-bold text-gray-700 mb-4 flex justify-between">
                📊  Grafik Total Pengaduan <span class="text-[10px] text-blue-500 font-normal italic">Update Realtime</span>
            </h3>
            <div class="h-[220px]"> {{-- Tinggi dikurangi agar tidak makan tempat --}}
                <canvas id="barChart"></canvas>
            </div>
        </div>

        {{-- GRAFIK DONUT: Dibuat Kecil --}}
        <div class="bg-white p-4 rounded-xl shadow-sm border flex flex-col items-center">
            <h3 class="text-sm font-bold text-gray-700 mb-2 self-start">📈 Grafik Status Pengaduan</h3>
            <div class="h-[180px] w-full">
                <canvas id="donutChart"></canvas>
            </div>
            <div class="flex gap-3 mt-2 text-[10px] font-bold">
                <span class="text-yellow-500">● PENDING</span>
                <span class="text-green-500">● SELESAI</span>
            </div>
        </div>

    </div>

    {{-- BARIS BAWAH: Pengguna & List --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mt-4">
        
        {{-- DISTRIBUSI PENGGUNA --}}
        <div class="bg-white p-4 rounded-xl shadow-sm border">
            <h3 class="text-sm font-bold text-gray-700 mb-3 text-center md:text-left">👥 Distribusi Pengguna</h3>
            <div class="grid grid-cols-3 gap-2">
                <div class="bg-indigo-50 p-2 rounded-lg text-center">
                    <p class="text-[9px] font-bold text-indigo-400">MHS</p>
                    <p class="text-lg font-black text-indigo-700">{{ $totalMahasiswa }}</p>
                </div>
                <div class="bg-purple-50 p-2 rounded-lg text-center">
                    <p class="text-[9px] font-bold text-purple-400">DOSEN</p>
                    <p class="text-lg font-black text-purple-700">{{ $totalDosen }}</p>
                </div>
                <div class="bg-pink-50 p-2 rounded-lg text-center">
                    <p class="text-[9px] font-bold text-pink-400">KARYAWAN</p>
                    <p class="text-lg font-black text-pink-700">{{ $totalKaryawan }}</p>
                </div>
            </div>
        </div>

        {{-- LIST PENGADUAN: Ringkas --}}
        <div class="bg-white p-4 rounded-xl shadow-sm border">
            <div class="flex justify-between items-center mb-2">
                <h3 class="text-sm font-bold text-gray-700">📩 Terbaru</h3>
                <a href="{{ route('admin.pengaduan.index') }}" class="text-[10px] text-blue-600 font-bold hover:underline">LIHAT SEMUA →</a>
            </div>
            <div class="space-y-2">
                @foreach($pengaduanTerbaru->take(3) as $p) {{-- Batasi hanya 3 agar tidak scroll --}}
                <div class="flex items-center justify-between p-2 bg-gray-50 rounded-lg border border-gray-100 text-xs">
                    <div class="flex items-center gap-2">
                        <span class="bg-white p-1 rounded shadow-sm">📍</span>
                        <div>
                            <p class="font-bold text-gray-700 leading-none">{{ Str::limit($p->judul, 20) }}</p>
                            <p class="text-[9px] text-gray-400 mt-1 uppercase">{{ $p->lokasi }}</p>
                        </div>
                    </div>
                    <span class="px-2 py-0.5 rounded-full text-[9px] font-bold 
                        {{ $p->status == 'Selesai' ? 'bg-green-100 text-green-600' : 'bg-yellow-100 text-yellow-600' }}">
                        {{ strtoupper($p->status) }}
                    </span>
                </div>
                @endforeach
            </div>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Bar Chart - Perbaikan ukuran bar dan grid
    new Chart(document.getElementById('barChart'), {
        type: 'bar',
        data: {
            labels: ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'],
            datasets: [{
                data: @json($dataBulananLengkap),
                backgroundColor: '#3b82f6',
                borderRadius: 4,
                barPercentage: 0.6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, ticks: { font: { size: 10 } }, grid: { color: '#f3f4f6' } },
                x: { grid: { display: false }, ticks: { font: { size: 10 } } }
            }
        }
    });

    // Donut Chart - Cutout lebih besar agar tipis
    new Chart(document.getElementById('donutChart'), {
        type: 'doughnut',
        data: {
            labels: ['Pending', 'Selesai'],
            datasets: [{
                data: [{{ $totalPending }}, {{ $totalSelesai }}],
                backgroundColor: ['#fbbf24', '#22c55e'],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '75%',
            plugins: { legend: { display: false } }
        }
    });
</script>
@endsection