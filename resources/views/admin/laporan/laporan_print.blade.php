@extends('layouts.print')

@section('title', 'Laporan Pengaduan Selesai')

@section('content')

<div class="kop">
    <img src="{{ asset('images/logo_pnl.png') }}" alt="Logo PNL" style="height:70px;">
    <h2>PERPUSTAKAAN POLITEKNIK NEGERI LHOKSEUMAWE</h2>
    <h3>Laporan Pengaduan Fasilitas Rusak (Selesai)</h3>
    <p class="small">Tanggal Cetak: {{ now()->format('d M Y') }}</p>
</div>

<table>
    <thead>
        <tr>
            <th>Judul Pengaduan</th>
            <th>Lokasi</th>
            <th>Nama Pengadu</th>
            <th>Status</th>
            <th>Tanggal Selesai</th>
        </tr>
    </thead>
    <tbody>
        @forelse($laporans as $laporan)
        <tr>
            <td>{{ $laporan->judul }}</td>
            <td>{{ $laporan->lokasi }}</td>
           <td>
    {{ $laporan->pengaduan->user->name ?? $laporan->nama_pengadu ?? 'Tidak Diketahui' }}
</td>

            <td class="text-center">Selesai</td>
            <td class="text-center">
                {{ $laporan->updated_at->format('d M Y') }}
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="5" class="text-center">
                Belum ada arsip laporan selesai.
            </td>
        </tr>
        @endforelse
    </tbody>
</table>

<p class="text-right small">
    Total Record: {{ $laporans->count() }}
</p>

@endsection
