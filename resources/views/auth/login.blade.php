@extends('layouts.auth')

@section('title', 'Login Pengaduan Fasilitas')

@section('content')
<section class="min-h-screen flex items-center justify-center bg-gray-100 px-4">
    <div class="w-full max-w-md bg-white shadow-xl border rounded-2xl p-8">

        <!-- HEADER -->
        <div class="text-center mb-6">
            <img src="https://cdn-icons-png.flaticon.com/512/9131/9131560.png"
                 class="w-14 h-14 mx-auto mb-2 drop-shadow">
            <h1 class="text-2xl font-bold text-gray-800">Login Pengaduan Fasilitas</h1>
            <p class="text-gray-500 text-sm italic mt-1">
                Silakan masuk untuk menggunakan sistem.
            </p>
        </div>

        <!-- PESAN ERROR -->
        @if($errors->any())
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 px-4 py-3 rounded mb-4">
                {{ $errors->first() }}
            </div>
        @endif

        <!-- FORM LOGIN -->
        <form method="POST" action="{{ route('login.submit') }}" autocomplete="off" class="space-y-4">
            @csrf

            <div>
                <label class="block text-gray-700 font-semibold text-sm">Email</label>
                <input type="email" name="email" autocomplete="off"
                       class="w-full mt-1 p-3 border rounded-xl shadow-sm focus:ring-2 focus:ring-blue-400 focus:outline-none"
                       placeholder="Masukkan email Anda" required>
            </div>

            <div>
                <label class="block text-gray-700 font-semibold text-sm">Password</label>
                <input type="password" name="password" autocomplete="new-password"
                       class="w-full mt-1 p-3 border rounded-xl shadow-sm focus:ring-2 focus:ring-blue-400 focus:outline-none"
                       placeholder="Masukkan password" required>
            </div>

            <button type="submit"
                    class="w-full py-3 mt-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-xl shadow transition">
                Login
            </button>
        </form>

        <p class="text-center text-sm text-gray-600 mt-5">
            Belum punya akun?
            <a href="{{ route('register') }}" class="text-blue-600 font-semibold hover:underline">
                Register
            </a>
        </p>

    </div>
</section>
@endsection
