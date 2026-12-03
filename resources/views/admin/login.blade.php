@extends('layouts.auth')

@section('title', 'Login Admin / Teknisi')

@section('content')
<div class="container mx-auto py-10">
    <div class="max-w-md mx-auto bg-white p-8 rounded shadow">
        <h2 class="text-2xl font-bold mb-6 text-center">Login Admin / Teknisi</h2>

        @if($errors->any())
            <div class="mb-4 text-red-500">
                {{ $errors->first() }}
            </div>
        @endif

        <!-- FORM LOGIN -->
        <form action="{{ route('admin.login.submit') }}" method="POST" autocomplete="off">
            @csrf

            <!-- TRICK HIDDEN INPUT UNTUK MENCEGAH AUTOFILL -->
            <input type="text" name="fakeusernameremembered" style="display:none">
            <input type="password" name="fakepasswordremembered" style="display:none">

            <!-- EMAIL -->
            <div class="mb-4">
                <label class="block font-semibold mb-1">Email</label>
                <input 
                    type="email" 
                    name="email" 
                    class="w-full border px-3 py-2 rounded" 
                    value="" 
                    placeholder="Masukkan email"
                    autocomplete="off"
                    required>
            </div>

            <!-- PASSWORD -->
            <div class="mb-4">
                <label class="block font-semibold mb-1">Password</label>
                <input 
                    type="password" 
                    name="password" 
                    class="w-full border px-3 py-2 rounded" 
                    value="" 
                    placeholder="Masukkan password"
                    autocomplete="new-password"
                    required>
            </div>

            <!-- BUTTON LOGIN -->
            <button 
                type="submit" 
                class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700">
                Login
            </button>
        </form>
    </div>
</div>
@endsection
