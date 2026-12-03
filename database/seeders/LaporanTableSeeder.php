<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Laporan;

class LaporanTableSeeder extends Seeder
{
    public function run()
    {
        $laporan = [
            [
                'judul'=>'Kursi Patah',
                'nama_pengadu'=>'Dwi Ida Rahmadani',
                'nim'=>'2024573010028',
                'no_hp'=>'081234567890',
                'lokasi'=>'Lab Komputer',
                'jenis_fasilitas'=>'Kursi',
                'deskripsi'=>'Kursi di lab komputer patah, mohon segera diperbaiki.',
                'status'=>'Pending',
                'tanggal'=>now()->toDateString(),
                'foto'=>null,
            ],
            [
                'judul'=>'Meja Rusak',
                'nama_pengadu'=>'Ahmad Fajar',
                'nim'=>'2024573010030',
                'no_hp'=>'081234567891',
                'lokasi'=>'Ruang Kelas A',
                'jenis_fasilitas'=>'Meja',
                'deskripsi'=>'Meja rusak, salah satu kaki patah.',
                'status'=>'Pending',
                'tanggal'=>now()->toDateString(),
                'foto'=>null,
            ],
            [
                'judul'=>'AC Mati',
                'nama_pengadu'=>'Rina Permata',
                'nim'=>'2024573010040',
                'no_hp'=>'081234567892',
                'lokasi'=>'Perpustakaan',
                'jenis_fasilitas'=>'AC',
                'deskripsi'=>'AC di perpustakaan mati, udara panas.',
                'status'=>'Menunggu',
                'tanggal'=>now()->toDateString(),
                'foto'=>null,
            ],
            [
                'judul'=>'Tabung Pecah',
                'nama_pengadu'=>'Hendra Saputra',
                'nim'=>'2024573010050',
                'no_hp'=>'081234567893',
                'lokasi'=>'Lab Kimia',
                'jenis_fasilitas'=>'Alat Praktikum',
                'deskripsi'=>'Tabung praktikum pecah, rawan kecelakaan.',
                'status'=>'Pending',
                'tanggal'=>now()->toDateString(),
                'foto'=>null,
            ],
            [
                'judul'=>'Kursi Rusak',
                'nama_pengadu'=>'Dewi Lestari',
                'nim'=>'2024573010060',
                'no_hp'=>'081234567894',
                'lokasi'=>'Ruang Dosen',
                'jenis_fasilitas'=>'Kursi',
                'deskripsi'=>'Kursi di ruang dosen patah.',
                'status'=>'Selesai',
                'tanggal'=>now()->toDateString(),
                'foto'=>null,
            ],
        ];

        foreach($laporan as $l){
            Laporan::create($l);
        }
    }
}
