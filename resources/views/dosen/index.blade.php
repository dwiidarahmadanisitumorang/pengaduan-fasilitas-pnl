@extends('layouts.app')

@section('content')
<div class="container">
    <h3 class="mb-4">👤 Daftar Dosen</h3>

    <a href="{{ route('dosen.create') }}" class="btn btn-primary mb-3">➕ Tambah Dosen</a>

    @if (session('success'))
        <div class="alert alert-success">✅ {{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>NIP</th>
                <th>NIDN</th>
                <th>Email</th>
                <th>Jabatan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($dosen as $index => $d)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $d->name }}</td>
                <td>{{ $d->nip ?? '-' }}</td>
                <td>{{ $d->nidn ?? '-' }}</td>
                <td>{{ $d->email }}</td>
                <td>{{ $d->jabatan ?? '-' }}</td>
                <td>
                    <a href="{{ route('dosen.show', $d->id) }}" class="btn btn-info btn-sm">Detail</a>
                    <a href="{{ route('dosen.edit', $d->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('dosen.destroy', $d->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin dihapus?')">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center">Belum ada data dosen</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
