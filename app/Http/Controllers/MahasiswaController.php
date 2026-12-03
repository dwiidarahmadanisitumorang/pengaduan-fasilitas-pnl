<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class MahasiswaController extends Controller
{
    public function index()
    {
        return view('mahasiswa.index');
    }
}
