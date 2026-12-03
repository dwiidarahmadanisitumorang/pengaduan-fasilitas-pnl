@extends('layouts.app')
@section('title', 'Detail Laporan')

@section('content')
<div class="container mt-4">
    <h3 class="mb-4 text-primary fw-bold">📋 Detail Laporan</h3>

    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body">
            <h5 class="fw-bold">{{ $laporan->judul }}</h5>
            <p><strong>Nama Pengadu:</strong> {{ $laporan->nama_pengadu }}</p>
            <p><strong>Lokasi:</strong> {{ $laporan->lokasi }}</p>
            <p><strong>Jenis Fasilitas:</strong> {{ $laporan->jenis_fasilitas }}</p>
            <p><strong>Deskripsi:</strong> {{ $laporan->deskripsi }}</p>
            <p><strong>Status:</strong> {{ $laporan->status }}</p>
            <p><strong>Tindakan:</strong> {{ $laporan->tindakan ?? '-' }}</p>

            @if($laporan->foto)
                <div class="mt-3">
                    <strong>Foto Bukti:</strong><br>
                    <img src="{{ asset('uploads/pengaduan/'.$laporan->foto) }}" width="300" class="rounded shadow">
                </div>
            @endif
        </div>
    </div>

    <a href="{{ route('laporan.index') }}" class="btn btn-secondary mt-3">Kembali</a>
</div>
@endsection
