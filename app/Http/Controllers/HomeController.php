<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengaduan; 

class HomeController extends Controller
{
    public function index()
    {
        $totalPengaduan = Pengaduan::count();
        $prosesPengaduan = Pengaduan::where('status', 'Diproses')->count();
        $selesaiPengaduan = Pengaduan::where('status', 'Selesai')->count();
        $pengaduans = Pengaduan::latest()->take(3)->get();

        return view('home', compact(
            'totalPengaduan',
            'prosesPengaduan',
            'selesaiPengaduan',
            'pengaduans'
        ));
    }
}
