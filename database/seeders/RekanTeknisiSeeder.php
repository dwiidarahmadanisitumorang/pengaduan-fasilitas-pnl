<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\RekanTeknisi;
use Illuminate\Support\Facades\Hash;

class RekanTeknisiSeeder extends Seeder
{
    public function run()
    {
        // Admin
        RekanTeknisi::updateOrCreate(
            ['email' => 'admin@pnl.ac.id'],
            [
                'nama' => 'Admin',
                'password' => Hash::make('admin123'),
                'no_hp' => '08123456789',
                'is_admin' => 1
            ]
        );

        // Teknisi
        RekanTeknisi::updateOrCreate(
            ['email' => 'teknisi@pnl.ac.id'],
            [
                'nama' => 'Teknisi',
                'password' => Hash::make('teknisi123'),
                'no_hp' => '08129876543',
                'is_admin' => 0
            ]
        );
    }
}
