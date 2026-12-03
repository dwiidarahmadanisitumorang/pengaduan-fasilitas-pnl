<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    // =========================
    // HALAMAN LOGIN
    // =========================
    public function showLogin()
    {
        return view('auth.login');
    }

    // =========================
    // PROSES LOGIN
    // =========================
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required'
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()->withErrors([
                'loginError' => 'Email atau password salah!'
            ]);
        }

        if (!in_array($user->role, ['mahasiswa', 'dosen', 'karyawan'])) {
            return back()->withErrors([
                'loginError' => 'Akses ditolak!'
            ]);
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('home');
    }

    // =========================
    // HALAMAN REGISTER
    // =========================
    public function showRegister()
    {
        return view('auth.register');
    }

    // =========================
    // PROSES REGISTER
    // =========================
    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'role'     => 'required|in:mahasiswa,dosen,karyawan',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
            'nim_nip'  => 'nullable|string|max:30',
            'jurusan'  => 'nullable|string|max:100',
            'prodi'    => 'nullable|string|max:100',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'role'     => $request->role,
            'email'    => $request->email,
            'password' => $request->password, // AUTO HASH dari MODEL
            'nim'      => $request->role === 'mahasiswa' ? $request->nim_nip : null,
            'nip'      => in_array($request->role, ['dosen','karyawan']) ? $request->nim_nip : null,
            'jurusan'  => $request->role === 'mahasiswa' ? $request->jurusan : null,
            'prodi'    => $request->role === 'mahasiswa' ? $request->prodi : null,
        ]);

        Auth::login($user);
        return redirect()->route('home');
    }

    // =========================
    // LOGOUT
    // =========================
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
