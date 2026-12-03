<!-- Sidebar -->
@php
    $currentRoute = Route::currentRouteName();
@endphp

<div class="bg-blue-600 text-white w-64 min-h-screen fixed">
    <div class="p-6 text-center font-bold text-xl border-b border-blue-500">
        Pengaduan Fasilitas
    </div>
    <ul class="mt-6">
        <li class="px-6 py-3 {{ $currentRoute == 'home' ? 'bg-blue-500' : 'hover:bg-blue-500' }}">
            <a href="{{ route('home') }}">Dashboard</a>
        </li>
        <li class="px-6 py-3 {{ Str::startsWith($currentRoute,'pengaduan') ? 'bg-blue-500' : 'hover:bg-blue-500' }}">
            <a href="{{ route('pengaduan.index') }}">Pengaduan</a>
        </li>
        <li class="px-6 py-3 {{ Str::startsWith($currentRoute,'laporan') ? 'bg-blue-500' : 'hover:bg-blue-500' }}">
            <a href="{{ route('laporan.index') }}">Laporan</a>
        </li>
        @if(Auth::check())
            <li class="px-6 py-3 hover:bg-blue-500">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left">Logout</button>
                </form>
            </li>
        @endif
    </ul>
</div>
