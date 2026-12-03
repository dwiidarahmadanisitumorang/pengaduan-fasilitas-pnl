<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Hash;

class RekanTeknisi extends Authenticatable
{
    use Notifiable;

    protected $table = 'rekan_teknisi'; // harus sama dengan nama tabel di database

    protected $fillable = [
        'name',
        'email',
        'password',
        'no_hp'
    ];

    protected $hidden = [
        'password',
        'remember_token'
    ];

    public function setPasswordAttribute($value)
    {
        if ($value) {
            $this->attributes['password'] = Hash::make($value);
        }
    }
}
