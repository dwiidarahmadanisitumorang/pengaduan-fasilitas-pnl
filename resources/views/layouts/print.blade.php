<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title')</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; color: #111; margin: 30px; }
        h1, h2, h3 { margin: 0; padding: 0; }
        .kop { text-align: center; margin-bottom: 20px; }
        .kop img { width: 80px; height: auto; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #999; padding: 6px; text-align: left; font-size: 12px; }
        th { background-color: #f2f2f2; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .small { font-size: 11px; }
        @media print {
            a { display: none; } /* hide links/buttons */
        }
    </style>
    <script>
        window.onload = function() {
            window.print(); // auto print saat halaman terbuka
        }
    </script>
</head>
<body>
    @yield('content')
</body>
</html>
