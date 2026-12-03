<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Teknisi</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

    <div class="flex justify-center items-center h-screen">
        <div class="w-full max-w-sm bg-white p-8 rounded-xl shadow-lg">

            <h2 class="text-2xl font-bold text-center mb-6">Login Teknisi</h2>

            @if(session('error'))
                <div class="bg-red-100 text-red-700 p-2 rounded mb-4 text-center">
                    {{ session('error') }}
                </div>
            @endif

            <form action="{{ route('teknisi.login.submit') }}" method="POST">
                @csrf

                <div class="mb-4">
                    <label class="block mb-1 font-semibold">Email</label>
                    <input type="email" name="email"
                           class="w-full px-3 py-2 border rounded-lg focus:ring focus:ring-blue-300"
                           placeholder="Email teknisi">
                </div>

                <div class="mb-4">
                    <label class="block mb-1 font-semibold">Password</label>
                    <input type="password" name="password"
                           class="w-full px-3 py-2 border rounded-lg focus:ring focus:ring-blue-300"
                           placeholder="Password">
                </div>

                <button type="submit"
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 rounded-lg">
                    Login
                </button>
            </form>

        </div>
    </div>

</body>
</html>
