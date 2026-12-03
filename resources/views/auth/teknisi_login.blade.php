<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Teknisi</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 flex items-center justify-center h-screen">

    <div class="w-full max-w-sm bg-white shadow-md rounded-lg p-6">
        <h2 class="text-2xl font-bold mb-6 text-center">Login Teknisi</h2>

        @if(session('error'))
            <div class="bg-red-200 text-red-700 p-2 rounded mb-3">
                {{ session('error') }}
            </div>
        @endif

        <form method="POST" action="{{ route('teknisi.login.submit') }}">
            @csrf

            <div class="mb-4">
                <label>Email</label>
                <input type="email" name="email" class="w-full border p-2 rounded" required>
            </div>

            <div class="mb-4">
                <label>Password</label>
                <input type="password" name="password" class="w-full border p-2 rounded" required>
            </div>

            <button type="submit"
                class="bg-green-600 hover:bg-green-700 text-white w-full py-2 rounded">
                Login
            </button>
        </form>

    </div>

</body>
</html>
