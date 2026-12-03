@extends('layouts.app')

@section('title', 'Dashboard Pengaduan Fasilitas')

@section('content')

<!-- BANNER GEDUNG FULLSCREEN MODERN -->
<section class="relative w-full h-screen flex items-center justify-center overflow-hidden"
         style="background-image: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('{{ asset('images/gedung.png') }}'); background-size: cover; background-position: center;">
    
    <div class="text-center text-white px-4">
        <!-- Teks Utama -->
        <h1 class="text-5xl md:text-6xl font-extrabold mb-4 drop-shadow-2xl opacity-0 animate-fadeInUp">
            Selamat Datang di Sistem Pengaduan Fasilitas Rusak
        </h1>

        <!-- Subjudul -->
        <p class="text-xl md:text-2xl font-semibold drop-shadow-lg opacity-0 animate-fadeInUp delay-200">
            POLITEKNIK NEGERI LHOKSEUMAWE
        </p>

        <!-- Tulisan statis (bukan tombol klik) -->
        <div class="mt-6 inline-block bg-yellow-500 text-white font-bold px-8 py-3 rounded-xl shadow-lg opacity-0 animate-fadeInUp delay-400 cursor-default">
            Segera Laporkan Kerusakan
        </div>
    </div>
</section>

<!-- Footer -->
<div class="text-center mt-6 text-gray-500 text-sm">
    © 2025 POLITEKNIK NEGERI LHOKSEUMAWE. All Rights Reserved.
</div>

<!-- Animasi Tailwind -->
<style>
@keyframes fadeInUp {
  0% { opacity: 0; transform: translateY(20px); }
  100% { opacity: 1; transform: translateY(0); }
}
.animate-fadeInUp { animation: fadeInUp 1s forwards; }
.animate-fadeInUp.delay-200 { animation-delay: 0.2s; }
.animate-fadeInUp.delay-400 { animation-delay: 0.4s; }
</style>

@endsection
