<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Support\Facades\Hash;

class User extends Authenticatable
{
    use HasApiTokens, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'nim',
        'nip',
        'jurusan',
        'prodi',
        'no_hp',
        'tanggal',
        'keahlian', // ✅ teknisi
        'jabatan'   // ✅ dosen & karyawan
    ];

    protected $hidden = [
        'password',
        'remember_token'
    ];

    // AUTO HASH PASSWORD
    public function setPasswordAttribute($value)
    {
        if (!empty($value)) {
            $this->attributes['password'] = Hash::make($value);
        }
    }
}
