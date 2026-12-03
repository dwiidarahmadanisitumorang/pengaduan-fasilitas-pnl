<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengaduan;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        // Ambil statistik
        $totalPengaduan = Pengaduan::count();
        $sedangDiproses = Pengaduan::where('status','Sedang Diproses')->count();
        $selesai = Pengaduan::where('status','Selesai')->count();
        $totalPengguna = User::count();

        
        $pengaduanTerbaru = Pengaduan::orderBy('created_at','desc')->take(5)->get();

        // Render view home.blade.php
        return view('home', compact(
            'totalPengaduan',
            'sedangDiproses',
            'selesai',
            'totalPengguna',
            'pengaduanTerbaru'
        ));
    }
}
