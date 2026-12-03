<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengaduan extends Model
{
    use HasFactory;

    protected $table = 'pengaduans';

    protected $fillable = [
        'user_id',
        'judul',
        'no_hp',
        'lokasi',
        'jenis_fasilitas',
        'deskripsi',
        'foto',
        'status',
        'tanggapan',
        'is_read'
    ];

    // ==========================
    // RELASI KE USER
    // ==========================
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
