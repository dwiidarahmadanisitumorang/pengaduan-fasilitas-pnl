<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Mahasiswa;

class MahasiswaTableSeeder extends Seeder
{
    public function run()
    {
        $mahasiswa = [
            ['user_id'=>3,'nama'=>'Dwi Ida Rahmadani','nim'=>'2024573010028','jurusan'=>'Teknik Informatika','prodi'=>'TI','no_hp'=>'081234567890'],
            ['user_id'=>4,'nama'=>'Ahmad Fajar','nim'=>'2024573010030','jurusan'=>'Teknik Elektro','prodi'=>'TE','no_hp'=>'081234567891'],
            ['user_id'=>8,'nama'=>'Rina Permata','nim'=>'2024573010035','jurusan'=>'Teknik Mesin','prodi'=>'TM','no_hp'=>'081234567892'],
            ['user_id'=>9,'nama'=>'Hendra Saputra','nim'=>'2024573010040','jurusan'=>'Teknik Sipil','prodi'=>'TS','no_hp'=>'081234567893'],
            ['user_id'=>10,'nama'=>'Dewi Lestari','nim'=>'2024573010045','jurusan'=>'Teknik Kimia','prodi'=>'TK','no_hp'=>'081234567894'],
        ];

        foreach($mahasiswa as $m){
            Mahasiswa::create($m);
        }
    }
}
