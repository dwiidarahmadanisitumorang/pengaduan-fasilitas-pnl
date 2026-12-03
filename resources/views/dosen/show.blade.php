@extends('layouts.app')

@section('content')
<div class="container">
    <h3>👤 Detail Dosen</h3>
    <div class="card p-3 mt-3">
        <p><strong>Nama:</strong> {{ $dosen->name }}</p>
        <p><strong>Email:</strong> {{ $dosen->email }}</p>
        <p><strong>NIP:</strong> {{ $dosen->nip ?? '-' }}</p>
        <p><strong>NIDN:</strong> {{ $dosen->nidn ?? '-' }}</p>
        <p><strong>Jabatan:</strong> {{ $dosen->jabatan ?? '-' }}</p>

        <a href="{{ route('dosen.index') }}" class="btn btn-secondary mt-3">← Kembali</a>
    </div>
</div>
@endsection
