<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class PerpusAuthController extends Controller
{
    // 1. Menampilkan form pendaftaran akun perpustakaan
    public function register()
    {
        return view('perpus_register');
    }

    // 2. Memproses dan menyimpan akun baru
    public function simpanRegister(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'role'     => 'required|in:pustakawan,anggota'
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => $request->role,
        ]);

        return redirect('/perpus/login')->with('sukses', 'Registrasi anggota/pustakawan berhasil! Silakan login.');
    }

    // 3. Menampilkan form login perpustakaan
    public function login()
    {
        return view('perpus_login');
    }

    // 4. Memverifikasi kredensial login
    public function cekLogin(Request $request)
    {
        $kredensial = $request->validate([
            'email'    => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::attempt($kredensial)) {
            $request->session()->regenerate();
            return redirect('/perpus/dashboard');
        }

        return back()->withErrors([
            'email' => 'Email atau Password salah! Akun tidak ditemukan.',
        ])->onlyInput('email');
    }

    // 5. Dashboard utama E-Perpustakaan
    public function dashboard()
    {
        return view('perpus_dashboard');
    }

    // 6. Logout dan pembersihan sesi
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/perpus/login')->with('sukses', 'Anda telah berhasil logout dari sistem E-Perpustakaan.');
    }
}
