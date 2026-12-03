@extends('layouts.app')

@section('title', 'Detail Pengguna')

@section('content')
<div class="container">
    <div class="card shadow-sm p-4">
        <h3 class="mb-4">Detail Pengguna</h3>
        <p><strong>Nama:</strong> {{ $pengguna->name }}</p>
        <p><strong>Email:</strong> {{ $pengguna->email }}</p>
        <p><strong>Role:</strong> {{ ucfirst($pengguna->role) }}</p>
        <p><strong>NIM:</strong> {{ $pengguna->nim ?? '-' }}</p>
        <p><strong>NIP:</strong> {{ $pengguna->nip ?? '-' }}</p>
        <p><strong>Jurusan:</strong> {{ $pengguna->jurusan ?? '-' }}</p>
        <p><strong>Prodi:</strong> {{ $pengguna->prodi ?? '-' }}</p>
        <a href="{{ route('pengguna.index') }}" class="btn btn-secondary mt-3">← Kembali</a>
    </div>
</div>
@endsection
