@extends('layouts.teknisi')

@section('title', 'Daftar Teknisi')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold">Daftar Teknisi</h2>
    <a href="{{ route('teknisi.create') }}" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">+ Tambah Teknisi</a>
</div>

<div class="bg-white p-6 rounded shadow overflow-x-auto">
    <table class="min-w-full table-auto border border-gray-300">
        <thead class="bg-gray-200">
            <tr>
                <th class="p-2 border">No</th>
                <th class="p-2 border">Nama</th>
                <th class="p-2 border">Email</th>
                <th class="p-2 border">No HP</th>
                <th class="p-2 border">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($teknisis as $index => $teknisi)
            <tr class="text-center border-b">
                <td class="p-2">{{ $index + 1 }}</td>
                <td class="p-2">{{ $teknisi->name }}</td>
                <td class="p-2">{{ $teknisi->email }}</td>
                <td class="p-2">{{ $teknisi->no_hp }}</td>
                <td class="p-2 space-x-2">
                    <a href="{{ route('teknisi.show', $teknisi->id) }}" class="bg-blue-500 text-white px-2 py-1 rounded hover:bg-blue-600">Detail</a>
                    <a href="{{ route('teknisi.edit', $teknisi->id) }}" class="bg-yellow-500 text-white px-2 py-1 rounded hover:bg-yellow-600">Edit</a>
                    <form action="{{ route('teknisi.destroy', $teknisi->id) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-red-500 text-white px-2 py-1 rounded hover:bg-red-600">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
