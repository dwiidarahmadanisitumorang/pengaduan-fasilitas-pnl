<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // Cek apakah admin sudah ada
        if (!Admin::where('email', 'admin@pnl.ac.id')->exists()) {
            Admin::create([
                'nama' => 'Admin',
                'email' => 'admin@pnl.ac.id',
                'password' => Hash::make('admin020406'), // password: admin123
            ]);
        }
    }
}
