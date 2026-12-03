<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Sistem Pengaduan Fasilitas')</title>

    <!-- Tailwind CSS -->
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>

<body class="bg-gray-100 font-sans">

    <!-- NAVBAR -->
    <nav class="bg-blue-700 text-white shadow p-4 flex justify-between items-center">
        <div class="text-xl font-bold">Sistem Pengaduan Fasilitas</div>
        
        <ul class="flex space-x-6">
            @auth
                <li>
                    <a href="{{ route('home') }}" class="hover:underline">Home</a>
                </li>
                <li>
                    <a href="{{ route('pengaduan.create') }}" class="hover:underline">Pengaduan</a>
                </li>
                <li>
                    <a href="{{ route('pengaduan.index') }}" class="hover:underline">Daftar Pengaduan</a>
                </li>
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="hover:underline">Logout</button>
                    </form>
                </li>
            @endauth

            @guest
                <li>
                    <a href="{{ route('login') }}" class="hover:underline">Login</a>
                </li>
                <li>
                    <a href="{{ route('register') }}" class="hover:underline">Register</a>
                </li>
            @endguest
        </ul>
    </nav>

    <!-- CONTENT -->
    <main class="mt-4 min-h-screen">
        @yield('content')
    </main>

    <!-- FOOTER -->
    <footer class="bg-blue-700 text-white mt-12 p-4 text-center">
        &copy; {{ date('Y') }} POLITEKNIK NEGERI LHOKSEUMAWE. All Rights Reserved.
    </footer>

</body>
</html>
