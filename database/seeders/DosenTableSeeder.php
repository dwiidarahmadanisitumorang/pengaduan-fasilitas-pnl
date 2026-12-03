<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Dosen;

class DosenTableSeeder extends Seeder
{
    public function run()
    {
        $dosen = [
            ['user_id'=>5,'nama'=>'Budi Santoso','nip'=>'1987654321','nidn'=>'0123456789','jabatan'=>'Dosen Tetap','no_hp'=>'081111111111'],
            ['user_id'=>11,'nama'=>'Rosa Marlina','nip'=>'1987654333','nidn'=>'0123456790','jabatan'=>'Dosen Tetap','no_hp'=>'081222222222'],
        ];

        foreach($dosen as $d){
            Dosen::create($d);
        }
    }
}
