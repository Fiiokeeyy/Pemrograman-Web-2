<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LaboratoriumController;

// Halaman utama otomatis mengarahkan ke direktori laboratorium
Route::get('/', function () {
    return redirect('/laboratorium');
});

// =========================================================================
// ROUTING SISTEM INFORMASI DIREKTORI & INVENTARIS LABORATORIUM KOMPUTER KAMPUS
// Menerapkan pola MVC murni: Tidak ada tag HTML atau logika array mentah di Route
// =========================================================================
Route::prefix('laboratorium')->group(function () {
    // 1. Menampilkan seluruh data lab dan total akumulasi PC
    Route::get('/', [LaboratoriumController::class, 'index']);

    // 2. Menampilkan detail spesifikasi dan fasilitas lab berdasarkan kode
    Route::get('/detail/{kode}', [LaboratoriumController::class, 'detail']);

    // 3. Memfilter lab berdasarkan status kesiapan ('Tersedia' atau 'Maintenance')
    Route::get('/status/{status?}', [LaboratoriumController::class, 'statusLab']);
});
