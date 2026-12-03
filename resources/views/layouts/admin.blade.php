<!-- resources/views/layouts/admin.blade.php -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Admin')</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex min-h-screen">

    <!-- ================= SIDEBAR ================= -->
    <aside class="w-64 bg-blue-700 text-white flex flex-col shadow-lg">

        <!-- PROFIL ADMIN -->
        <div class="p-6 flex flex-col items-center border-b border-blue-600">
            <div class="bg-white rounded-full w-20 h-20 mb-4 flex items-center justify-center">
                <span class="text-blue-700 font-bold text-2xl">
                    {{ Auth::check() ? strtoupper(substr(Auth::user()->name,0,1)) : 'A' }}
                </span>
            </div>
            <p class="font-semibold text-sm">
                {{ Auth::check() ? Auth::user()->name : 'Admin' }}
            </p>
            <p class="text-xs text-blue-200">
                {{ Auth::check() ? Auth::user()->email : 'admin@pnl.ac.id' }}
            </p>
            <span class="mt-1 text-[10px] bg-yellow-400 text-black px-2 py-0.5 rounded-full">
                ADMIN
            </span>
        </div>

        <!-- MENU -->
        <nav class="flex-1 px-4 py-6 text-sm">
            <a href="{{ route('admin.dashboard') }}" class="block py-2 px-4 rounded hover:bg-blue-600 transition mb-2">
                📊 Dashboard
            </a>

            <a href="{{ route('admin.pengaduan.index') }}" class="block py-2 px-4 rounded hover:bg-blue-600 transition mb-2">
                📥 Pengaduan
            </a>

            <a href="{{ route('admin.laporan.index') }}" class="block py-2 px-4 rounded hover:bg-blue-600 transition mb-2">
                📄 Laporan
            </a>

            <a href="{{ route('admin.users.index') }}" class="block py-2 px-4 rounded hover:bg-blue-600 transition mb-2">
                👥 Pengguna
            </a>
        </nav>

        <!-- LOGOUT -->
        <form method="POST" action="{{ route('admin.logout') }}" class="p-4 border-t border-blue-600">
            @csrf
            <button type="submit" class="w-full bg-red-600 hover:bg-red-700 py-2 rounded text-sm font-semibold transition">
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
