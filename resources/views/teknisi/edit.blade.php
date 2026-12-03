@extends('layouts.teknisi')

@section('title', 'Edit Teknisi')

@section('content')
<h2 class="text-2xl font-bold mb-4">Edit Teknisi</h2>

<form action="{{ route('teknisi.update', $teknisi->id) }}" method="POST" class="bg-white p-6 rounded shadow max-w-lg">
    @csrf
    @method('PUT')
    <div class="mb-4">
        <label class="block mb-1 font-semibold">Nama</label>
        <input type="text" name="name" value="{{ $teknisi->name }}" class="w-full border px-3 py-2 rounded" required>
    </div>
    <div class="mb-4">
        <label class="block mb-1 font-semibold">Email</label>
        <input type="email" name="email" value="{{ $teknisi->email }}" class="w-full border px-3 py-2 rounded" required>
    </div>
    <div class="mb-4">
        <label class="block mb-1 font-semibold">No HP</label>
        <input type="text" name="no_hp" value="{{ $teknisi->no_hp }}" class="w-full border px-3 py-2 rounded">
    </div>
    <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">Update</button>
    <a href="{{ route('teknisi.index') }}" class="bg-gray-400 text-white px-4 py-2 rounded hover:bg-gray-500">Batal</a>
</form>
@endsection
