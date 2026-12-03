<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TeknisiAuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.teknisi_login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $credentials = [
            'email' => $request->email,
            'password' => $request->password,
            'role' => 'teknisi',
        ];

        if (!Auth::guard('teknisi')->attempt($credentials)) {
            return back()
                ->withInput($request->only('email'))
                ->with('error', 'Email atau password salah!');
        }

        $request->session()->regenerate();

        return redirect()->route('teknisi.dashboard');
    }

    public function logout(Request $request)
    {
        Auth::guard('teknisi')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('teknisi.login');
    }
}
