@extends('layouts.app')

@section('title', 'Daftar Pengguna')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3">Daftar Pengguna</h1>
    <a href="{{ route('pengguna.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Tambah Pengguna
    </a>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="card shadow-sm">
    <div class="card-body table-responsive">
        <table id="pengguna-table" class="table table-striped table-bordered align-middle">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>NIM / NIP</th>
                    <th>Jurusan</th>
                    <th>Prodi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</div>

<!-- Modal Hapus -->
<div class="modal fade" id="hapusModal" tabindex="-1">
  <div class="modal-dialog">
    <form id="hapusForm" method="POST">
        @csrf
        @method('DELETE')
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Hapus Pengguna</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">Apakah Anda yakin ingin menghapus pengguna ini?</div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-danger">Hapus</button>
            </div>
        </div>
    </form>
  </div>
</div>
@endsection

@section('scripts')
<script>
$(function() {
    var table = $('#pengguna-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: '{{ route("pengguna.data") }}',
        columns: [
            { data: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'name' },
            { data: 'email' },
            { data: 'role' },
            { 
                data: null,
                render: function(data, type, row) {
                    return row.nim ? row.nim : (row.nip ? row.nip : '-');
                },
                orderable: false,
                searchable: false
            },
            { data: 'jurusan', defaultContent: '-' },
            { data: 'prodi', defaultContent: '-' },
            { 
                data: null,
                render: function(data, type, row) {
                    return `
                        <a href="/pengguna/${row.id}/edit" class="btn btn-sm btn-warning me-1">
                            <i class="bi bi-pencil-square"></i>
                        </a>
                        <button class="btn btn-sm btn-danger" onclick="hapusPengguna(${row.id})">
                            <i class="bi bi-trash"></i>
                        </button>`;
                },
                orderable: false,
                searchable: false
            }
        ],
        order: [[1, 'asc']],
        responsive: true,
        paging: false,    // hilangkan pagination
        info: false,      // hilangkan info "Showing x to y"
        lengthChange: false,
        searching: true,
        language: {
            search: "Cari:",
            zeroRecords: "Data tidak ditemukan"
        }
    });
});

function hapusPengguna(id){
    $('#hapusForm').attr('action', '{{ url("pengguna") }}/' + id);
    new bootstrap.Modal(document.getElementById('hapusModal')).show();
}
</script>
@endsection
