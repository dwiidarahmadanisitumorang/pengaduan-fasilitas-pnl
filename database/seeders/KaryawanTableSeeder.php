<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Karyawan;

class KaryawanTableSeeder extends Seeder
{
    public function run()
    {
        $karyawan = [
            ['user_id'=>6,'nama'=>'Siti Nurhaliza','bagian_kerja'=>'Administrasi','no_hp'=>'081333333333'],
            ['user_id'=>12,'nama'=>'Andi Prasetyo','bagian_kerja'=>'Keuangan','no_hp'=>'081444444444'],
        ];

        foreach($karyawan as $k){
            Karyawan::create($k);
        }
    }
}
