@extends('layouts.app')

@section('title','Tambah Pengguna')

@section('content')
<div class="container">
    <h1 class="h3 mb-4">Tambah Pengguna</h1>

    @if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
    </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('pengguna.store') }}" method="POST">
                @csrf
                <div class="mb-3"><label>Nama</label><input type="text" name="name" class="form-control" value="{{ old('name') }}" required></div>
                <div class="mb-3"><label>Email</label><input type="email" name="email" class="form-control" value="{{ old('email') }}" required></div>
                <div class="mb-3"><label>Password</label><input type="password" name="password" class="form-control" required></div>
                <div class="mb-3"><label>Konfirmasi Password</label><input type="password" name="password_confirmation" class="form-control" required></div>
                <div class="mb-3">
                    <label>Role</label>
                    <select name="role" class="form-control" required>
                        <option value="">Pilih Role</option>
                        <option value="mahasiswa">Mahasiswa</option>
                        <option value="dosen">Dosen</option>
                        <option value="karyawan">Karyawan</option>
                        <option value="admin">Admin</option>
                        <option value="teknisi">Teknisi</option>
                    </select>
                </div>
                <div class="mb-3"><label>NIM (Mahasiswa)</label><input type="text" name="nim" class="form-control"></div>
                <div class="mb-3"><label>NIP (Dosen/Karyawan/Admin/Teknisi)</label><input type="text" name="nip" class="form-control"></div>
                <div class="mb-3"><label>Jurusan</label><input type="text" name="jurusan" class="form-control"></div>
                <div class="mb-3"><label>Prodi</label><input type="text" name="prodi" class="form-control"></div>
                <button type="submit" class="btn btn-success"><i class="bi bi-save"></i> Simpan</button>
                <a href="{{ route('pengguna.index') }}" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Batal</a>
            </form>
        </div>
    </div>
</div>
@endsection
