@extends('layouts.app')

@section('title','Sistem Pengaduan Fasilitas Rusak')

@section('content')

<nav class="w-full bg-white shadow fixed top-0 left-0 z-50">
    <div class="container mx-auto px-6 py-4 flex justify-between items-center">
        <a href="/" class="text-xl font-bold text-blue-700 flex items-center gap-3">
            <img src="{{ asset('images/logo_pnl.png') }}" class="h-10 w-10" alt="Logo PNL">
            <span>Pengaduan Fasilitas</span>
        </a>

        <div class="flex space-x-4 text-gray-700 font-semibold items-center">
            <a href="/" class="flex items-center gap-2 px-4 py-2 border border-blue-700 rounded-lg bg-blue-50 hover:bg-blue-100 hover:text-blue-700 transition duration-300">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-blue-700" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/>
                </svg>
                Home
            </a>
            <a href="{{ route('login') }}" class="flex items-center gap-2 px-4 py-2 border border-blue-700 rounded-lg bg-blue-50 hover:bg-blue-100 hover:text-blue-700 transition duration-300">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-blue-700" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 12c2.7 0 4.875-2.175 4.875-4.875S14.7 2.25 12 2.25 7.125 4.425 7.125 7.125 9.3 12 12 12zm0 2.25c-3.075 0-9.225 1.575-9.225 4.65v2.325h18.45v-2.325c0-3.075-6.15-4.65-9.225-4.65z"/>
                </svg>
                Login
            </a>
        </div>
    </div>
</nav>

<section class="relative h-screen w-full flex items-center justify-center overflow-hidden"
         style="background: linear-gradient(to bottom, rgba(0,0,0,0.7), rgba(0,0,0,0.3)), url('{{ asset('images/gedung.png') }}') center/cover no-repeat;">
    
    <div class="text-center text-white px-4 relative z-10">
        <h1 class="text-5xl md:text-6xl font-bold mb-4 drop-shadow-2xl opacity-0 animate-fadeInUp">
            SELAMAT DATANG DI SISTEM <br> PENGADUAN FASILITAS RUSAK 
        </h1>
        <p class="text-xl md:text-2xl font-semibold drop-shadow-lg opacity-0 animate-fadeInUp delay-200">
            POLITEKNIK NEGERI LHOKSEUMAWE
        </p>

        <button onclick="showLoginNotif()"
                class="mt-8 inline-block bg-yellow-500 hover:bg-yellow-600 text-white font-bold px-8 py-4 rounded-xl shadow-lg transform transition duration-500 hover:scale-105 opacity-0 animate-fadeInUp delay-400">
            Segera Laporkan Kerusakan
        </button>

        <div id="notifLogin"
             class="hidden mt-6 mx-auto w-max bg-white text-gray-800 px-6 py-3 rounded-lg shadow-2xl border-l-4 border-blue-500 flex items-center gap-3 opacity-0 transition-opacity duration-500">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M12 2a10 10 0 110 20 10 10 0 010-20z"/>
            </svg>
            <span class="font-bold">Silakan login terlebih dahulu!</span>
        </div>
    </div>
</section>

<section class="py-24 bg-gray-50">
    <div class="container mx-auto px-4 text-center">
        <h2 class="text-3xl font-bold mb-12">Cara Mengajukan Pengaduan</h2>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            @php
                $steps = [
                    ['title' => 'Buat Akun', 'desc' => 'Sebelum menulis laporan, buat akun terlebih dahulu.'],
                    ['title' => 'Tulis Laporan', 'desc' => 'Laporkan fasilitas rusak dan lampirkan foto sebagai bukti.'],
                    ['title' => 'Proses Tindak Lanjut', 'desc' => 'Admin atau teknisi akan menindaklanjuti laporan.'],
                    ['title' => 'Selesai', 'desc' => 'Laporan akan diproses hingga dinyatakan selesai.']
                ];
            @endphp

            @foreach($steps as $item)
            <div class="bg-white p-10 rounded-2xl shadow-md hover:shadow-xl hover:-translate-y-2 transition duration-300 flex flex-col items-center">
                <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center font-bold text-xl mb-4">
                    {{ $loop->iteration }}
                </div>
                <h3 class="font-bold text-xl mb-3">{{ $item['title'] }}</h3>
                <p class="text-gray-600 leading-relaxed">{{ $item['desc'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

<section class="py-24 bg-white">
    <div class="container mx-auto px-4 text-center">
        <h2 class="text-3xl font-bold mb-12 text-gray-800">Statistik Laporan</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="bg-blue-600 text-white p-12 rounded-2xl shadow-lg hover:bg-blue-700 transition">
                <h3 class="text-6xl font-extrabold mb-3">{{ $totalPengaduan }}</h3>
                <p class="text-lg font-medium uppercase tracking-widest">Total Pengaduan</p>
            </div>
            <div class="bg-yellow-400 text-gray-900 p-12 rounded-2xl shadow-lg hover:bg-yellow-500 transition">
                <h3 class="text-6xl font-extrabold mb-3">{{ $prosesPengaduan }}</h3>
                <p class="text-lg font-medium uppercase tracking-widest">Pending / Proses</p>
            </div>
            <div class="bg-green-500 text-white p-12 rounded-2xl shadow-lg hover:bg-green-600 transition">
                <h3 class="text-6xl font-extrabold mb-3">{{ $selesaiPengaduan }}</h3>
                <p class="text-lg font-medium uppercase tracking-widest">Selesai</p>
            </div>
        </div>
    </div>
</section>

<section class="py-24 bg-gray-50">
    <div class="container mx-auto px-4 text-center">
        <h2 class="text-3xl font-bold mb-12">Laporan Terbaru</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach($pengaduans as $p)
                @php
                    $imagePath = $p->foto && file_exists(public_path('uploads/pengaduan/'.$p->foto))
                                 ? asset('uploads/pengaduan/'.urlencode($p->foto))
                                 : asset('images/placeholder.png');
                @endphp
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden border border-gray-100 group transition hover:shadow-2xl">
                    <div class="overflow-hidden">
                        <img src="{{ $imagePath }}" class="w-full h-56 object-cover group-hover:scale-110 transition duration-500" alt="{{ $p->judul }}">
                    </div>
                    <div class="p-6 text-left">
                        <h3 class="font-bold text-xl mb-2 text-gray-800 line-clamp-1">{{ $p->judul }}</h3>
                        <p class="text-gray-600 mb-1 flex items-center gap-2">
                             <span class="text-gray-400">📍</span> {{ $p->lokasi }}
                        </p>
                        <p class="text-gray-500 text-sm mb-4 italic">
                            📅 {{ \Carbon\Carbon::parse($p->tanggal)->format('d M Y') }}
                        </p>
                        <span class="inline-block px-4 py-1.5 rounded-full text-xs font-bold tracking-wider uppercase
                            {{ $p->status == 'Pending' ? 'bg-yellow-100 text-yellow-700' :
                               ($p->status == 'Diproses' ? 'bg-blue-100 text-blue-700' :
                               ($p->status == 'Selesai' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700')) }}">
                            {{ $p->status }}
                        </span>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="py-24 bg-white">
    <div class="container mx-auto px-4">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <h2 class="text-3xl font-bold mb-4">Pertanyaan yang Sering Diajukan</h2>
            <p class="text-gray-600">Berikut merupakan daftar pertanyaan yang sering diajukan oleh pengguna terkait website pengaduan fasilitas.</p>
        </div>
        
        <div class="space-y-4 max-w-3xl mx-auto">
            @php
                $faq = [
                    "Bagaimana cara membuat laporan?" => "Anda harus login terlebih dahulu, lalu masuk ke menu 'Buat Laporan'.",
                    "Apakah laporan saya diproses langsung?" => "Laporan akan diverifikasi oleh admin sebelum ditindaklanjuti.",
                    "Berapa lama proses perbaikan?" => "Tergantung tingkat kerusakan dan ketersediaan teknisi.",
                    "Bagaimana mengetahui status laporan?" => "Anda bisa melihat status di menu 'Laporan Saya'.",
                    "Apakah bisa mengedit laporan?" => "Laporan yang sudah diverifikasi tidak bisa diedit kembali."
                ];
            @endphp
            @foreach($faq as $q => $a)
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 cursor-pointer faq-item hover:border-blue-500 transition duration-300">
                <h3 class="font-bold text-lg flex justify-between items-center text-gray-800">
                    {{ $loop->iteration }}. {{ $q }}
                    <span class="faq-icon text-2xl text-blue-500 transition-transform duration-300">+</span>
                </h3>
                <div class="faq-content hidden mt-4 text-gray-600 border-t pt-4 leading-relaxed">
                    {{ $a }}
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<footer class="bg-gray-900 text-gray-300">
    <div class="max-w-7xl mx-auto px-6 py-16">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
            <div>
                <h2 class="text-2xl font-bold text-white mb-4">Lokasi Kampus</h2>
                <p class="text-xl font-bold text-blue-400 mb-6">Politeknik Negeri Lhokseumawe</p>
                <div class="space-y-4">
                    <p class="flex items-start gap-4">
                        <span class="text-2xl">📍</span>
                        <span class="leading-relaxed">
                            Jl. Banda Aceh - Medan Km. 280,3<br>
                            Buketrata, Mesjid Punteut, Blang Mangat,<br>
                            Lhokseumawe, Aceh.
                        </span>
                    </p>
                    <p class="flex items-center gap-4">
                        <span class="text-xl">✉</span>
                        <span>poltek@pnl.ac.id</span>
                    </p>
                </div>
            </div>
            <div class="w-full h-72 rounded-2xl overflow-hidden shadow-2xl border border-gray-700">
                <iframe 
                    class="w-full h-full grayscale invert opacity-80 hover:grayscale-0 hover:invert-0 hover:opacity-100 transition duration-700"
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3973.816654817112!2d97.1561021!3d5.1332616!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x304778be9314c449%3A0xc392816f9f582f05!2sPoliteknik%20Negeri%20Lhokseumawe!5e0!3m2!1sid!2sid!4v1700000000000" 
                    loading="lazy">
                </iframe>
            </div>
        </div>
    </div>
    <div class="border-t border-gray-800 py-6 text-center text-sm">
        &copy; {{ date('Y') }} Politeknik Negeri Lhokseumawe. All rights reserved.
    </div>
</footer>

<style>
    @keyframes fadeInUp {
        0% { opacity: 0; transform: translateY(30px); }
        100% { opacity: 1; transform: translateY(0); }
    }
    .animate-fadeInUp { animation: fadeInUp 1s forwards ease-out; }
    .delay-200 { animation-delay: 0.2s; }
    .delay-400 { animation-delay: 0.4s; }
    
    .faq-item.active .faq-icon { transform: rotate(45deg); color: #ef4444; }
</style>

<script>
    // Fungsi Notifikasi Login
    function showLoginNotif() {
        const box = document.getElementById('notifLogin');
        box.classList.remove('hidden');
        setTimeout(() => box.style.opacity = "1", 50);

        setTimeout(() => {
            box.style.opacity = "0";
            setTimeout(() => box.classList.add('hidden'), 500);
        }, 3000);
    }

    // Fungsi FAQ Accordion
    document.querySelectorAll(".faq-item").forEach(item => {
        item.addEventListener("click", () => {
            const content = item.querySelector(".faq-content");
            const icon = item.querySelector(".faq-icon");
            
            // Toggle Content
            content.classList.toggle("hidden");
            item.classList.toggle("active");
            
            // Toggle Icon Text
            icon.textContent = content.classList.contains("hidden") ? "+" : "×";
        });
    });
</script>

@endsection