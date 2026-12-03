@extends('layouts.teknisi')

@section('title', 'Update Status Laporan')

@section('content')
<div class="max-w-3xl mx-auto p-6 bg-white rounded-xl shadow">

    <h2 class="text-2xl font-bold mb-4">Update Status Laporan</h2>

    <div class="mb-4">
        <p><strong>Judul:</strong> {{ $laporan->judul }}</p>
        <p><strong>Deskripsi:</strong> {{ $laporan->deskripsi }}</p>
        <p><strong>Lokasi:</strong> {{ ucfirst($laporan->lokasi) }}</p>
        <p><strong>Prioritas:</strong> {{ $laporan->prioritas }}</p>
    </div>

    <form action="{{ route('teknisi.updateStatus', $laporan->id) }}" method="POST">
        @csrf
        <div class="mb-4">
            <label class="block font-semibold mb-2">Status</label>
            <select name="status" class="w-full border rounded px-3 py-2">
                <option value="Pending" {{ $laporan->status == 'Pending' ? 'selected' : '' }}>Pending</option>
                <option value="Selesai" {{ $laporan->status == 'Selesai' ? 'selected' : '' }}>Selesai</option>
            </select>
        </div>

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Update</button>
        <a href="{{ route('teknisi.laporan') }}" class="ml-2 bg-gray-400 text-white px-4 py-2 rounded hover:bg-gray-500">Batal</a>
    </form>
</div>
@endsection
