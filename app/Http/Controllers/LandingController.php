<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengaduan;

class LandingController extends Controller
{
    public function index()
    {
        $pengaduans = Pengaduan::latest()->take(6)->get();
        $totalPengaduan = Pengaduan::count();
        $prosesPengaduan = Pengaduan::where('status','Diproses')->count();
        $selesaiPengaduan = Pengaduan::where('status','Selesai')->count();

        return view('landing', compact('pengaduans', 'totalPengaduan', 'prosesPengaduan', 'selesaiPengaduan'));
    }
}
