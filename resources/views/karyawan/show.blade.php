@extends('layouts.app')

@section('content')
<div class="container">
    <h3>👤 Detail Karyawan</h3>
    <div class="card p-3 mt-3">
        <p><strong>Nama:</strong> {{ $karyawan->name }}</p>
        <p><strong>Email:</strong> {{ $karyawan->email }}</p>
        <p><strong>Bagian Kerja:</strong> {{ $karyawan->bagian_kerja ?? '-' }}</p>

        <a href="{{ route('karyawan.index') }}" class="btn btn-secondary mt-3">← Kembali</a>
    </div>
</div>
@endsection
