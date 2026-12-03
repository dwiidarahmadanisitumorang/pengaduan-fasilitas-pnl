@extends('layouts.app')

@section('title','Tambah Laporan')

@section('content')
<div class="container mt-5">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-primary">
            <i class="bi bi-plus-circle me-2"></i> Tambah Laporan
        </h3>
        <a href="{{ route('laporan.index') }}" class="btn btn-outline-secondary btn-lg">
            <i class="bi bi-arrow-left-circle me-1"></i> Kembali
        </a>
    </div>

    {{-- Error --}}
    @if($errors->any())
        <div class="alert alert-danger shadow-sm rounded-3">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li class="fw-semibold">{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('laporan.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        {{-- Hidden default status --}}
        <input type="hidden" name="status" value="pending">

        {{-- Identitas Pengadu --}}
        <div class="card mb-4 shadow-sm border rounded-4 p-4">
            <h5 class="fw-bold mb-3 text-secondary border-bottom pb-2">
                <i class="bi bi-person-badge me-2"></i> Identitas Pengadu
            </h5>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold text-dark">Nama Pengadu <span class="text-danger">*</span></label>
                    <input type="text" name="nama_pengadu" class="form-control shadow-sm" value="{{ old('nama_pengadu', auth()->user()->name ?? '') }}" placeholder="Masukkan nama lengkap" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold text-dark">Kategori Pengadu <span class="text-danger">*</span></label>
                    <select name="kategori" id="kategoriPengadu" class="form-select shadow-sm" required>
                        <option value="" disabled selected>-- Pilih Kategori --</option>
                        <option value="mahasiswa" {{ old('kategori')=='mahasiswa'?'selected':'' }}>Mahasiswa</option>
                        <option value="dosen" {{ old('kategori')=='dosen'?'selected':'' }}>Dosen/Karyawan</option>
                    </select>
                </div>
            </div>

            {{-- Mahasiswa --}}
            <div id="mahasiswaFields" style="display:none;">
                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold text-dark">NIM</label>
                        <input type="text" name="nim" class="form-control shadow-sm" value="{{ old('nim') }}" placeholder="Masukkan NIM">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold text-dark">Jurusan</label>
                        <input type="text" name="jurusan" class="form-control shadow-sm" value="{{ old('jurusan') }}" placeholder="Masukkan Jurusan">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold text-dark">Prodi</label>
                        <input type="text" name="prodi" class="form-control shadow-sm" value="{{ old('prodi') }}" placeholder="Masukkan Prodi">
                    </div>
                </div>
            </div>

            {{-- Dosen/Karyawan --}}
            <div id="dosenFields" style="display:none;">
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-dark">NIP</label>
                        <input type="text" name="nip" class="form-control shadow-sm" value="{{ old('nip') }}" placeholder="Masukkan NIP">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-dark">Jabatan</label>
                        <input type="text" name="jabatan" class="form-control shadow-sm" value="{{ old('jabatan') }}" placeholder="Masukkan Jabatan">
                    </div>
                </div>
            </div>

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold text-dark">No HP</label>
                    <input type="text" name="no_hp" class="form-control shadow-sm" value="{{ old('no_hp') }}" placeholder="Contoh: 081234567890">
                </div>
            </div>
        </div>

        {{-- Detail Laporan --}}
        <div class="card mb-4 shadow-sm border rounded-4 p-4">
            <h5 class="fw-bold mb-3 text-secondary border-bottom pb-2">
                <i class="bi bi-file-earmark-text me-2"></i> Detail Laporan
            </h5>

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold text-dark">Judul Laporan <span class="text-danger">*</span></label>
                    <input type="text" name="judul" class="form-control shadow-sm" value="{{ old('judul') }}" placeholder="Masukkan judul laporan" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold text-dark">Lokasi <span class="text-danger">*</span></label>
                    <input type="text" name="lokasi" class="form-control shadow-sm" value="{{ old('lokasi') }}" placeholder="Lokasi fasilitas bermasalah" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold text-dark">Jenis Fasilitas <span class="text-danger">*</span></label>
                    <select name="jenis_fasilitas" id="jenisFasilitas" class="form-select shadow-sm" required>
                        <option value="" disabled selected>-- Pilih Jenis Fasilitas --</option>
                        <option value="AC" {{ old('jenis_fasilitas')=='AC'?'selected':'' }}>AC</option>
                        <option value="Kursi" {{ old('jenis_fasilitas')=='Kursi'?'selected':'' }}>Kursi</option>
                        <option value="Meja" {{ old('jenis_fasilitas')=='Meja'?'selected':'' }}>Meja</option>
                        <option value="Lainnya" {{ old('jenis_fasilitas')=='Lainnya'?'selected':'' }}>Lainnya</option>
                    </select>
                    <input type="text" id="jenisLainnya" name="jenis_lainnya" class="form-control shadow-sm mt-2" placeholder="Ketik jenis fasilitas lain" style="display:none;">
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold text-dark">Deskripsi <span class="text-danger">*</span></label>
                    <textarea name="deskripsi" class="form-control shadow-sm" rows="5" placeholder="Tuliskan detail keluhan atau masalah" required>{{ old('deskripsi') }}</textarea>
                </div>
            </div>
        </div>

        {{-- Upload Foto --}}
        <div class="card mb-4 shadow-sm border rounded-4 p-4">
            <h5 class="fw-bold mb-3 text-secondary border-bottom pb-2">
                <i class="bi bi-image me-2"></i> Upload Foto (Opsional)
            </h5>
            <input type="file" name="foto" class="form-control shadow-sm mb-3" accept="image/*" onchange="previewImage(event)">
            <img id="preview" class="img-fluid rounded shadow-sm d-none" style="max-height: 300px;">
        </div>

        {{-- Tombol --}}
        <div class="d-flex gap-2 mb-5">
            <button type="submit" class="btn btn-success shadow-sm">
                <i class="bi bi-save me-1"></i> Simpan Laporan
            </button>
            <a href="{{ route('laporan.index') }}" class="btn btn-outline-secondary shadow-sm">Batal</a>
        </div>
    </form>
</div>

<script>
    // Show fields
    const kategori = document.getElementById('kategoriPengadu');
    const mahasiswaFields = document.getElementById('mahasiswaFields');
    const dosenFields = document.getElementById('dosenFields');

    kategori.addEventListener('change', function() {
        if(this.value === 'mahasiswa'){
            mahasiswaFields.style.display='block';
            dosenFields.style.display='none';
        } else if(this.value==='dosen'){
            mahasiswaFields.style.display='none';
            dosenFields.style.display='block';
        } else {
            mahasiswaFields.style.display='none';
            dosenFields.style.display='none';
        }
    });

    // Show "Lainnya"
    const jenisFasilitas = document.getElementById('jenisFasilitas');
    const jenisLainnya = document.getElementById('jenisLainnya');

    jenisFasilitas.addEventListener('change', function(){
        if(this.value==='Lainnya'){
            jenisLainnya.style.display='block';
        } else {
            jenisLainnya.style.display='none';
        }
    });

    // Preview image
    function previewImage(event){
        const preview = document.getElementById('preview');
        preview.src = URL.createObjectURL(event.target.files[0]);
        preview.classList.remove('d-none');
    }
</script>
@endsection
