<!-- resources/views/dashboard/topbar.blade.php -->
<div class="ml-64 bg-gray-100 p-4 flex justify-between items-center shadow">
    <div>
        <h1 class="text-2xl font-bold">Welcome, {{ Auth::user()->name }}</h1>
        <p class="text-gray-600">Role: {{ ucfirst(Auth::user()->role) }}</p>
    </div>
    <div>
        <a href="{{ route('logout') }}" class="bg-red-500 px-4 py-1 rounded hover:bg-red-600 transition">Logout</a>
    </div>
</div>
