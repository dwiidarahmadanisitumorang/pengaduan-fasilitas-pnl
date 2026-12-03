@extends('layouts.app')

@section('title','Edit Pengguna')

@section('content')
<div class="container">
    <h1 class="h3 mb-4">Edit Pengguna</h1>

    @if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
    </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('pengguna.update',$pengguna->id) }}" method="POST">
                @csrf @method('PUT')
                <div class="row mb-3">
                    <div class="col-md-6"><label>Nama</label><input type="text" name="name" class="form-control" value="{{ old('name',$pengguna->name) }}" required></div>
                    <div class="col-md-6"><label>Email</label><input type="email" name="email" class="form-control" value="{{ old('email',$pengguna->email) }}" required></div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6"><label>Password (kosongkan jika tidak ingin diubah)</label><input type="password" name="password" class="form-control"></div>
                    <div class="col-md-6"><label>Konfirmasi Password</label><input type="password" name="password_confirmation" class="form-control"></div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6"><label>Role</label>
                        <select name="role" class="form-control" required>
                            <option value="mahasiswa" {{ $pengguna->role=='mahasiswa'?'selected':'' }}>Mahasiswa</option>
                            <option value="dosen" {{ $pengguna->role=='dosen'?'selected':'' }}>Dosen</option>
                            <option value="karyawan" {{ $pengguna->role=='karyawan'?'selected':'' }}>Karyawan</option>
                            <option value="admin" {{ $pengguna->role=='admin'?'selected':'' }}>Admin</option>
                            <option value="teknisi" {{ $pengguna->role=='teknisi'?'selected':'' }}>Teknisi</option>
                        </select>
                    </div>
                    <div class="col-md-6"><label>NIM</label><input type="text" name="nim" class="form-control" value="{{ old('nim',$pengguna->nim) }}"></div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6"><label>NIP</label><input type="text" name="nip" class="form-control" value="{{ old('nip',$pengguna->nip) }}"></div>
                    <div class="col-md-6"><label>Jurusan</label><input type="text" name="jurusan" class="form-control" value="{{ old('jurusan',$pengguna->jurusan) }}"></div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6"><label>Prodi</label><input type="text" name="prodi" class="form-control" value="{{ old('prodi',$pengguna->prodi) }}"></div>
                    <div class="col-md-6 d-flex align-items-end">
                        <button type="submit" class="btn btn-success me-2"><i class="bi bi-pencil-square"></i> Update</button>
                        <a href="{{ route('pengguna.index') }}" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Batal</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
