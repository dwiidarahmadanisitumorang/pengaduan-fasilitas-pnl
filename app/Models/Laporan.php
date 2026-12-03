<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Laporan extends Model
{
    use HasFactory;

    protected $fillable = [
        'pengaduan_id',
        'judul',
        'nama_pengadu',
        'nim',
        'jurusan',
        'prodi',
        'nip',
        'jabatan',
        'no_hp',
        'lokasi',
        'jenis_fasilitas',
        'deskripsi',
        'foto',
        'status',
        'tindakan',
        'tanggal',
        'rekan_teknisi_id'
    ];

    // ==========================
    // RELASI KE PENGADUAN
    // ==========================
    public function pengaduan()
    {
        return $this->belongsTo(Pengaduan::class, 'pengaduan_id');
    }

    // ==========================
    // RELASI KE TEKNISI
    // ==========================
    public function teknisi()
    {
        return $this->belongsTo(RekanTeknisi::class, 'rekan_teknisi_id');
    }
}
