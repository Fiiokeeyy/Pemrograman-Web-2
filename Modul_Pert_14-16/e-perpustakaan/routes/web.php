<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PerpusAuthController;
use App\Http\Controllers\PerpusLaporanController;

// Redirect halaman utama ke login perpustakaan
Route::get('/', function () {
    return redirect('/perpus/login');
});

// =========================================================================
// ROUTING SISTEM AUTENTIKASI & HAK AKSES PORTAL E-PERPUSTAKAAN KAMPUS
// =========================================================================
Route::prefix('perpus')->group(function () {
    // 1. Registrasi Akun (Pustakawan / Anggota)
    Route::get('/register', [PerpusAuthController::class, 'register']);
    Route::post('/register', [PerpusAuthController::class, 'simpanRegister']);

    // 2. Login Akun (name 'login' agar redirect middleware auth bawaan Laravel otomatis mengarah ke sini)
    Route::get('/login', [PerpusAuthController::class, 'login'])->name('login');
    Route::post('/login', [PerpusAuthController::class, 'cekLogin']);

    // 3. Halaman yang mewajibkan Login (middleware auth)
    Route::middleware('auth')->group(function () {
        // Dashboard utama
        Route::get('/dashboard', [PerpusAuthController::class, 'dashboard']);

        // Logout
        Route::post('/logout', [PerpusAuthController::class, 'logout']);

        // 4. Halaman Khusus Pustakawan (middleware role:pustakawan)
        Route::get('/kelola-buku', function () {
            return "<div style='font-family: sans-serif; max-width: 650px; margin: 50px auto; padding: 30px; background: #fff; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); border-left: 6px solid #0284c7;'>
                        <h2 style='color: #0369a1; margin-top: 0;'>Panel Manajemen & Kurasi Buku (Khusus Pustakawan)</h2>
                        <p style='color: #334155;'>Selamat datang Pustakawan! Anda memiliki otorisasi penuh untuk menambah buku baru, mengatur stok rak, dan memvalidasi pengembalian.</p>
                        <hr style='border: 0; border-top: 1px solid #e2e8f0; margin: 20px 0;'>
                        <a href='" . url('/perpus/dashboard') . "' style='display: inline-block; background: #0284c7; color: white; padding: 9px 18px; text-decoration: none; border-radius: 6px; font-weight: 600;'>&laquo; Kembali ke Dashboard</a>
                    </div>";
        })->middleware('role:pustakawan');

        // 5. Halaman Khusus Anggota / Mahasiswa (middleware role:anggota)
        Route::get('/pinjam-buku', function () {
            return "<div style='font-family: sans-serif; max-width: 650px; margin: 50px auto; padding: 30px; background: #fff; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); border-left: 6px solid #10b981;'>
                        <h2 style='color: #059669; margin-top: 0;'>Formulir Peminjaman Buku Mandiri (Khusus Anggota)</h2>
                        <p style='color: #334155;'>Halo Anggota Perpustakaan! Anda dapat mencari buku dan mengajukan peminjaman buku untuk masa pinjam 7 hari ke depan.</p>
                        <hr style='border: 0; border-top: 1px solid #e2e8f0; margin: 20px 0;'>
                        <a href='" . url('/perpus/dashboard') . "' style='display: inline-block; background: #10b981; color: white; padding: 9px 18px; text-decoration: none; border-radius: 6px; font-weight: 600;'>&laquo; Kembali ke Dashboard</a>
                    </div>";
        })->middleware('role:anggota');
    });

    // 6. Halaman Web Client Konsumen RESTful API Katalog Buku (Modul 15)
    Route::get('/katalog-api', function () {
        return view('perpus_katalog_api');
    });

    // 7. Halaman Laporan & Export PDF/Excel Koleksi Buku (Modul 17)
    Route::prefix('laporan')->group(function () {
        Route::get('/', [PerpusLaporanController::class, 'index']);
        Route::get('/pdf', [PerpusLaporanController::class, 'exportPdf']);
        Route::get('/excel', [PerpusLaporanController::class, 'exportExcel']);
    });
});

// Route Fallback Custom 404 (Modul 16)
Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});
