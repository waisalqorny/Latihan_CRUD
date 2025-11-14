<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        // 1. Tambahkan Validasi
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $username = $request->username;
        $password = $request->password;

        // 2. Perbaikan Struktur If-Else
        // Login sederhana tanpa database
        if ($username == 'admin' && $password == '123') {
            // Simpan user ke session
            session(['user' => $username]);
            return redirect()->route('dashboard');
        }

        // Jika salah, kembali ke halaman login dengan pesan error
        return back()->with('error', 'Username atau Password salah!');
    }

    public function dashboard()
    {
        // Cek apakah user sudah login
        if (!session('user')) {
            // Jika belum, tendang ke halaman login
            return redirect()->route('login');
        }
        
        // Jika sudah, tampilkan dashboard
        return view('dashboard');
    }

    public function logout()
    {
        // Hapus semua data session
        session()->flush();
        return redirect()->route('login');
    }
}