<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UsersTableSeeder extends Seeder
{
    public function run()
    {
        $users = [
            ['name' => 'Admin Kampus', 'email' => 'admin@kampus.ac.id', 'password' => 'password123', 'role' => 'admin'],
            ['name' => 'Operator', 'email' => 'operator@kampus.ac.id', 'password' => 'password123', 'role' => 'operator'],
            ['name' => 'Dwi Ida Rahmadani', 'email' => 'dwiida@student.kampus.ac.id', 'password' => 'password123', 'role' => 'mahasiswa'],
            ['name' => 'Ahmad Fajar', 'email' => 'ahmad@student.kampus.ac.id', 'password' => 'password123', 'role' => 'mahasiswa'],
            ['name' => 'Budi Santoso', 'email' => 'budi.dosen@kampus.ac.id', 'password' => 'password123', 'role' => 'dosen'],
            ['name' => 'Siti Nurhaliza', 'email' => 'siti.karyawan@kampus.ac.id', 'password' => 'password123', 'role' => 'karyawan'],
            ['name' => 'Agus Wijaya', 'email' => 'agus.teknisi@kampus.ac.id', 'password' => 'password123', 'role' => 'teknisi'],
            ['name' => 'Rina Permata', 'email' => 'rina@student.kampus.ac.id', 'password' => 'password123', 'role' => 'mahasiswa'],
            ['name' => 'Hendra Saputra', 'email' => 'hendra@student.kampus.ac.id', 'password' => 'password123', 'role' => 'mahasiswa'],
            ['name' => 'Dewi Lestari', 'email' => 'dewi@student.kampus.ac.id', 'password' => 'password123', 'role' => 'mahasiswa'],
        ];

        foreach ($users as $user) {
            User::create([
                'name' => $user['name'],
                'email' => $user['email'],
                'password' => Hash::make($user['password']),
                'role' => $user['role'],
            ]);
        }
    }
}
