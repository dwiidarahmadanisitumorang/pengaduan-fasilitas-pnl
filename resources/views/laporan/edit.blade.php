@extends('layouts.app')
@section('title', 'Update Laporan')

@section('content')
<div class="container mt-4">
    <h3 class="mb-4 text-primary fw-bold">🛠️ Update Status & Tindakan</h3>

    <form action="{{ route('laporan.update', $laporan->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select" required>
                <option value="Pending" {{ $laporan->status == 'Pending' ? 'selected' : '' }}>Pending</option>
                <option value="Proses" {{ $laporan->status == 'Proses' ? 'selected' : '' }}>Proses</option>
                <option value="Menunggu" {{ $laporan->status == 'Menunggu' ? 'selected' : '' }}>Menunggu</option>
                <option value="Selesai" {{ $laporan->status == 'Selesai' ? 'selected' : '' }}>Selesai</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Tindakan</label>
            <textarea name="tindakan" rows="4" class="form-control">{{ old('tindakan', $laporan->tindakan) }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        <a href="{{ route('laporan.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
