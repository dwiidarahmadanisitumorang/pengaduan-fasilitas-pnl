<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    // Menampilkan form login
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // Proses login
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($request->only('email', 'password'))) {
            $user = Auth::user();

            // Admin & Teknisi → Dashboard
            if ($user->role == 'admin' || $user->role == 'teknisi') {
                return redirect('/dashboard');
            }

            // Mahasiswa / Dosen / Karyawan → Halaman Gedung
            return redirect('/home');
        }

        return back()->withErrors(['error' => 'Email atau password salah besar !']);
    }

    // Logout
    public function logout()
    {
        Auth::logout();
        return redirect('/login');
    }
}
