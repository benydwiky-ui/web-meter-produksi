<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    // Proses login web
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // --- LOGIKA OTORISASI WEB ---
            // Cek apakah yang login adalah Admin
            if (Auth::user()->role === 'admin') {
                return redirect()->intended('/dashboard');
            }

            // Jika yang login adalah Petugas (atau role lain), blokir aksesnya
            Auth::logout();
            return back()->withErrors([
                'email' => 'Akses ditolak. Akun petugas hanya bisa login melalui aplikasi mobile (Flutter).',
            ])->onlyInput('email');
        }

        return back()->withErrors([
            'email' => 'Email atau password yang Anda masukkan salah.',
        ])->onlyInput('email');
    }

    // Proses logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect('/login');
    }
}