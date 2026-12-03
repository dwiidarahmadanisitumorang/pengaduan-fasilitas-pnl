<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pengaduan;

class PengaduanTableSeeder extends Seeder
{
    /**
     * Jalankan seeder untuk tabel pengaduans.
     */
    public function run()
    {
        $pengaduans = [
            [
                'judul' => 'Kursi Patah',
                'nama_pengadu' => 'Dwi Ida Rahmadani',
                'nim' => '2024573010028',
                'no_hp' => '081234567890',
                'lokasi' => 'Lab Komputer',
                'jenis_fasilitas' => 'Kursi',
                'deskripsi' => 'Kursi di lab komputer patah, mohon segera diperbaiki.',
                'foto' => null,
                'status' => 'Belum Diproses',
                'tanggal' => now()->toDateString(),
            ],
            [
                'judul' => 'AC Rusak',
                'nama_pengadu' => 'Ahmad Fauzi',
                'nim' => '2024573010030',
                'no_hp' => '081298765432',
                'lokasi' => 'Ruang Kelas A',
                'jenis_fasilitas' => 'AC',
                'deskripsi' => 'AC tidak dingin sama sekali.',
                'foto' => null,
                'status' => 'Belum Diproses',
                'tanggal' => now()->toDateString(),
            ],
            // Tambahkan data lain sesuai kebutuhan
        ];

        foreach ($pengaduans as $data) {
            Pengaduan::create($data);
        }
    }
}
