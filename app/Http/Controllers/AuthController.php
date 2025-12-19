<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // --- FITUR 1: PROSES LOGIN (Bisa Email / Username) ---
    public function login(Request $request)
    {
        // 1. Validasi input
        $request->validate([
            'login' => 'required', // Bisa diisi email atau username
            'password' => 'required',
        ]);

        // 2. Cek apakah inputnya Email atau Username?
        $inputType = filter_var($request->input('login'), FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        // 3. Tampung data login
        $credentials = [
            $inputType => $request->input('login'),
            'password' => $request->input('password')
        ];

        // 4. Proses Masuk
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('dashboard');
        }

        // 5. Jika Gagal
        return back()->withErrors([
            'login' => 'Username/Email atau password salah!',
        ]);
    }

    // --- FITUR 2: PROSES LOGOUT (Keluar) ---
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        // Kembali ke halaman login awal
        return redirect('/');
    }
}