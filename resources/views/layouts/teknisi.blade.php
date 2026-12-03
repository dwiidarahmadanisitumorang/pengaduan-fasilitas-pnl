<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Teknisi')</title>

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 flex min-h-screen">

    <!-- ================= SIDEBAR ================= -->
    <aside class="w-64 bg-blue-700 text-white flex flex-col shadow-lg">

        <!-- PROFIL -->
        <div class="p-6 flex flex-col items-center border-b border-blue-600">
            <div class="bg-white rounded-full w-20 h-20 mb-4 flex items-center justify-center">
                <span class="text-blue-700 font-bold text-2xl">
                    {{ strtoupper(substr(Auth::guard('teknisi')->user()->name,0,1)) }}
                </span>
            </div>
            <p class="font-semibold text-sm">
                {{ Auth::guard('teknisi')->user()->name }}
            </p>
            <p class="text-xs text-blue-200">
                {{ Auth::guard('teknisi')->user()->email }}
            </p>
        </div>

        <!-- MENU -->
        <nav class="flex-1 px-4 py-6 text-sm">
            <a href="{{ route('teknisi.dashboard') }}"
               class="block py-2 px-4 rounded hover:bg-blue-600 transition mb-2">
                🛠️ Dashboard
            </a>

            <a href="{{ route('teknisi.laporan') }}"
               class="block py-2 px-4 rounded hover:bg-blue-600 transition mb-2">
                📋 Lihat Laporan
            </a>
        </nav>

        <!-- LOGOUT -->
        <form method="POST" action="{{ route('teknisi.logout') }}" class="p-4 border-t border-blue-600">
            @csrf
            <button
                type="submit"
                class="w-full bg-red-600 hover:bg-red-700 py-2 rounded text-sm font-semibold transition">
                Logout
            </button>
        </form>

    </aside>
    <!-- ================= END SIDEBAR ================= -->

    <!-- ================= MAIN CONTENT ================= -->
    <main class="flex-1 p-8 overflow-y-auto">
        @yield('content')
    </main>

</body>
</html>
