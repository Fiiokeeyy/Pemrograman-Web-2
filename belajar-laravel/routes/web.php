<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MataKuliahController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\NilaiAkademikController;
use App\Http\Controllers\LaporanController;

Route::get('/', function () {
    return view('welcome');
});

// ==========================================
// PRAKTIK MODUL 12: PENGENALAN FRAMEWORK LARAVEL & ROUTING
// ==========================================

// Praktik 1: Route Sederhana (Mengembalikan Teks & Tag HTML)
Route::get('/salam', function () {
    return "Selamat Pagi! Saya sedang belajar Framework Laravel.";
});

Route::get('/info-kampus', function () {
    return "<h1>Portal Akademik Kampus</h1><p>Selamat datang di sistem informasi terpadu.</p>";
});

// Praktik 2: Route dengan Parameter Wajib (Required Parameters)
Route::get('/mahasiswa/{nama}', function ($nama) {
    return "Halo, ini adalah halaman profil mahasiswa bernama: <b>" . $nama . "</b>";
});

Route::get('/nilai/{matkul}/{skor}', function ($matkul, $skor) {
    return "Mata Kuliah: <b>" . $matkul . "</b> <br> Nilai Akhir: <b>" . $skor . "</b>";
});

// Praktik 3: Route dengan Parameter Opsional (Optional Parameters)
Route::get('/katalog/{kategori?}', function ($kategori = 'Semua Kategori Barang') {
    return "Menampilkan daftar produk untuk kategori: <b>" . $kategori . "</b>";
});

// Praktik 4: Membatasi Format Parameter Route (Regular Expression Constraints)
Route::get('/cek-nim/{nim}', function ($nim) {
    return "NIM Mahasiswa valid: " . $nim;
})->where('nim', '[0-9]+');

// Praktik 5: Menghubungkan Route dengan File Tampilan (View) & Mengirim Data
Route::get('/biodata', function () {
    return view('biodata', [
        'nim'      => '231011401814',
        'nama'     => 'Aufa Wafi Dhaifullah',
        'prodi'    => 'Teknik Informatika',
        'semester' => 4
    ]);
});

// Praktik 6: Route Grouping (prefix)
Route::prefix('admin')->group(function () {
    Route::get('/dosen', function () {
        return "Halaman Manajemen Data Dosen (Panel Admin)";
    });

    Route::get('/jadwal', function () {
        return "Halaman Pengaturan Jadwal Kuliah (Panel Admin)";
    });
});

// Proyek Mini Terpadu: Portal Perpustakaan Kampus
Route::prefix('perpustakaan')->group(function () {
    Route::get('/', function () {
        return view('perpus_beranda', [
            'nama_perpus' => 'Perpustakaan Digital Universitas',
            'alamat'      => 'Gedung Rektorat Lantai 2'
        ]);
    });

    Route::get('/koleksi', function () {
        return view('perpus_koleksi');
    });

    Route::get('/buku/{judul}', function ($judul) {
        $judul_rapi = str_replace('-', ' ', $judul);
        return "<h2>Detail Informasi Buku</h2>
                <p>Judul Buku yang Anda pilih: <b>" . $judul_rapi . "</b></p>
                <p>Status Ketersediaan: <span style='color:green;'>Tersedia di Rak A2</span></p>
                <a href='" . url('/perpustakaan/koleksi') . "'>&laquo; Kembali ke Koleksi Buku</a>";
    });
});

// ==========================================
// TUGAS MANDIRI MODUL 12: SISTEM INFORMASI KLINIK KESEHATAN KAMPUS
// ==========================================
Route::prefix('klinik')->group(function () {
    // 1. Halaman Utama Klinik (GET /klinik)
    Route::get('/', function () {
        return view('klinik_utama', [
            'nama_klinik'     => 'Klinik Pratama Sehat Kampus',
            'jam_operasional' => 'Senin - Jumat, 08:00 - 16:00 WIB',
            'kepala_klinik'   => 'dr. Aufa Wafi Dhaifullah, Sp.KKLP'
        ]);
    });

    // 2. Halaman Daftar Layanan (GET /klinik/layanan)
    Route::get('/layanan', function () {
        return view('klinik_layanan');
    });

    // 3. Halaman Detail Layanan Dinamis (GET /klinik/poli/{nama_poli?})
    Route::get('/poli/{nama_poli?}', function ($nama_poli = null) {
        if ($nama_poli) {
            $pesan = "Anda sedang melihat jadwal dan layanan untuk: Poli " . htmlspecialchars($nama_poli);
        } else {
            $pesan = "Anda sedang melihat jadwal dan layanan untuk: Poli Umum (Default)";
        }

        return "<div style='font-family: sans-serif; max-width: 600px; margin: 40px auto; padding: 25px; border-radius: 10px; background: #fff; box-shadow: 0 4px 12px rgba(0,0,0,0.1); border-left: 5px solid #0d9488;'>
                    <h2 style='color: #0d9488; margin-top: 0;'>Detail Layanan Poliklinik</h2>
                    <p style='font-size: 16px; color: #333;'>" . $pesan . "</p>
                    <hr style='border: 0; border-top: 1px solid #e2e8f0; margin: 20px 0;'>
                    <a href='" . url('/klinik/layanan') . "' style='display: inline-block; background: #0d9488; color: white; padding: 8px 16px; text-decoration: none; border-radius: 6px; font-size: 14px;'>&laquo; Kembali ke Daftar Layanan</a>
                </div>";
    });

    // 4. Halaman Nomor Antrean Pasien (GET /klinik/antrean/{nomor})
    Route::get('/antrean/{nomor}', function ($nomor) {
        return "<div style='font-family: sans-serif; max-width: 500px; margin: 40px auto; padding: 30px; border-radius: 12px; background: #ffffff; box-shadow: 0 4px 15px rgba(0,0,0,0.1); text-align: center; border: 2px dashed #0d9488;'>
                    <h2 style='color: #0d9488; margin-top: 0;'>KARTU ANTREAN PASIEN</h2>
                    <div style='font-size: 48px; font-weight: bold; color: #0f766e; margin: 15px 0;'>#" . $nomor . "</div>
                    <p style='font-size: 16px; color: #333;'>Nomor Antrean Anda adalah: <b>" . $nomor . "</b>.<br>Silakan menunggu panggilan di ruang tunggu.</p>
                    <hr style='border: 0; border-top: 1px solid #e2e8f0; margin: 20px 0;'>
                    <a href='" . url('/klinik') . "' style='display: inline-block; background: #64748b; color: white; padding: 8px 16px; text-decoration: none; border-radius: 6px; font-size: 14px;'>&laquo; Kembali ke Beranda</a>
                </div>";
    })->where('nomor', '[0-9]+');

    // 5. Halaman Kontak Darurat (GET /klinik/kontak)
    Route::get('/kontak', function () {
        return view('klinik_kontak');
    });
});

// ==========================================
// PRAKTIK MODUL 13: MVC PADA LARAVEL (KATALOG MATA KULIAH)
// ==========================================
Route::prefix('matakuliah')->group(function () {
    Route::get('/', [MataKuliahController::class, 'index']);
    Route::get('/{kode}', [MataKuliahController::class, 'detail']);
});

// ==========================================
// PRAKTIK MODUL 14: AUTENTIKASI DAN OTORISASI ROLE
// ==========================================
Route::get('/register', [AuthController::class, 'tampilRegister']);
Route::post('/register', [AuthController::class, 'prosesRegister']);
Route::get('/login', [AuthController::class, 'tampilLogin'])->name('login');
Route::post('/login', [AuthController::class, 'prosesLogin']);

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [AuthController::class, 'dashboard']);
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/panel-admin', function () {
        return "<h1>Panel Ruang Server Admin</h1><p>Halo Admin! Kamu memiliki hak akses penuh di halaman ini.</p><a href='/dashboard'>Kembali ke Dashboard</a>";
    })->middleware('role:admin');

    Route::get('/krs-mahasiswa', function () {
        return "<h1>Halaman Pengisian KRS Mahasiswa</h1><p>Silakan pilih mata kuliah sesuai peminatan kamu semester ini.</p><a href='/dashboard'>Kembali ke Dashboard</a>";
    })->middleware('role:mahasiswa');
});

// ==========================================
// PRAKTIK MODUL 15: RESTFUL API CLIENT (PORTAL MAHASISWA)
// ==========================================
Route::get('/client-mahasiswa', function () {
    return view('client_mahasiswa');
});

// ==========================================
// PRAKTIK MODUL 16: TESTING, DEBUGGING & ERROR HANDLING
// ==========================================
Route::prefix('uji-nilai')->group(function () {
    Route::get('/', [NilaiAkademikController::class, 'index']);
    Route::get('/hitung/{nim}', [NilaiAkademikController::class, 'hitungIp']);
});

// ==========================================
// PRAKTIK MODUL 17: LAPORAN PDF, EXCEL (CSV) & CETAK WEB
// ==========================================
Route::prefix('laporan')->group(function () {
    Route::get('/', [LaporanController::class, 'index']);
    Route::get('/pdf', [LaporanController::class, 'exportPdf']);
    Route::get('/excel', [LaporanController::class, 'exportExcel']);
});

// Route Fallback (Custom Error 404 Page)
Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});
