# Dokumentasi Praktikum Pemrograman Web 2 - Pertemuan 16
**Topik:** Automated Testing, Debugging, & Robust Error Handling pada Laravel  
**Mahasiswa:** Aufa Wafi Dhaifullah  
**Tools Pengembangan:** Visual Studio Code, XAMPP (Apache & MySQL Server), Terminal PowerShell / Git Bash  
**Database Server:** MySQL (Port 3306, User: `root`, Password: none)

---

## 1. Ringkasan Modul 16
Modul 16 merupakan modul penutup praktikum Pemrograman Web 2 yang berfokus pada penjaminan mutu perangkat lunak (*Software Quality Assurance & Resilience*):
1. **Automated Feature Testing:** Menguji fungsionalitas rute, response status HTTP, dan struktur data menggunakan PHPUnit framework di Laravel.
2. **Exception & Error Handling (Try-Catch):** Menangkap potensi kegagalan sistem agar aplikasi tidak mengalami *crash* (Internal Server Error 500) yang tidak terkendali.
3. **Application Logging:** Mencatat setiap anomali dan galat ke dalam file `storage/logs/laravel.log` menggunakan Facade `Illuminate\Support\Facades\Log`.
4. **Custom HTTP Error Pages:** Merancang antarmuka ramah pengguna (*user-friendly*) saat terjadi galat HTTP 404 (Not Found) melalui view `resources/views/errors/404.blade.php`.
5. **Debugging Helpers:** Pemanfaatan fungsi dump-and-die (`dd()`) untuk inspeksi variabel secara mendalam pada proses pengembangan.

---

## 2. Bagian A: Latihan Praktik (Ekosistem SIAKAD Kampus)
Latihan praktik dikembangkan di dalam direktori project utama `belajar-laravel` dengan basis data MySQL `db_belajar_laravel`.

### A.1 Struktur File yang Dibuat (Sesuai Buku Modul Halaman 8–19)
1. **Custom 404 Page:** `resources/views/errors/404.blade.php`  
   Tampilan kustom penanganan galat HTTP 404 Not Found sesuai template modul PDF.
2. **Controller Pengujian & Error Handling:** `app/Http/Controllers/NilaiAkademikController.php`  
   - Data simulasi mahasiswa: Rizky Pratama (`2410114001`), Siti Nabila (`2410114002`), dan Budi Hartono (`2410114003` dengan total SKS = 0).
   - Rute: `GET /uji-nilai` (Daftar Mahasiswa & Aksi Uji) dan `GET /uji-nilai/hitung/{nim}` (Kalkulasi IP).
   - Fitur Debugging: Parameter query `?debug=1` untuk demonstrasi inspeksi data mendalam menggunakan fungsi `dd($data)`.
   - Blok `try-catch`: Melempar `Exception` jika total SKS = 0 (mencegah *division by zero*), mencatat galat ke `storage/logs/laravel.log` via `Log::error()`, dan menampilkan pesan ramah di layar tanpa crash HTTP 500.
   - Pengecekan `abort(404)` jika NIM tidak terdaftar di sistem.
3. **Views:**  
   - `resources/views/nilai_index.blade.php`: Antarmuka panel simulasi pengujian dengan tombol Hitung IP, tombol Debug dd(), dan tautan uji NIM palsu (404).
   - `resources/views/nilai_hasil.blade.php`: Antarmuka hasil perhitungan IP, kuota SKS semester depan, atau kotak peringatan sistem dari blok try-catch.
4. **Automated Feature Test:** `tests/Feature/NilaiAkademikTest.php`  
   Menjalankan 4 pengujian otomatis via Terminal VS Code:
   - `test_halaman_utama_uji_nilai_dapat_diakses` (HTTP 200 OK)
   - `test_perhitungan_ip_mahasiswa_normal_akurat` (Kalkulasi IP 3.80 & Kuota 24 SKS)
   - `test_error_handling_saat_total_sks_bernilai_nol` (Pesan peringatan aman saat SKS = 0)
   - `test_nim_tidak_terdaftar_menampilkan_error_404` (Respon HTTP 404 Not Found)

### A.2 Hasil Eksekusi Unit Test Latihan di Terminal
```bash
cd belajar-laravel
php artisan test --filter NilaiAkademikTest
```
**Hasil:** `4 passed, 9 assertions (PASS 100%)`

---

## 3. Bagian B: Tugas Mandiri (Portal E-Perpustakaan Kampus)
Tugas mandiri terintegrasi pada direktori terpadu `Modul_Pert_14-16/e-perpustakaan` dengan basis data MySQL tunggal `db_eperpustakaan`.

### B.1 Peningkatan Fitur & Error Handling
1. **Custom 404 Library Page:** `resources/views/errors/404.blade.php`  
   Desain antarmuka 404 profesional dengan palet Slate & Navy Blue, tipografi Plus Jakarta Sans, tautan navigasi langsung ke Katalog API Buku dan Login.
2. **Exception Handling & Logging pada API:** `app/Http/Controllers/Api/BukuApiController.php`  
   - Seluruh method RESTful API (`index`, `store`, `show`, `update`, `destroy`) dibungkus dalam blok `try-catch` dengan pencatatan `Log::error` dan `Log::info`.
   - Ditambahkan endpoint logika peminjaman: `POST /api/buku/{id}/simulasi-pinjam` yang memvalidasi durasi peminjaman (maksimal 14 hari) dan ketersediaan stok fisik buku. Jika melanggar, melempar Exception yang ditangkap secara elegan dengan HTTP 400 JSON.
3. **Database Seeder:** `database/seeders/DatabaseSeeder.php`  
   Menyediakan akun pustakawan (`admin@perpus.ac.id`), anggota (`aufa@mahasiswa.ac.id`), dan koleksi buku awal perpustakaan.

### B.2 Tabel Laporan Pengujian (QA & Debugging Report)
Sesuai format instruksi Tugas Mandiri Modul 16 (Halaman 21):

| No | Skenario Pengujian | Input / Tindakan | Output yang Diharapkan | Status | Catatan |
| :---: | :--- | :--- | :--- | :---: | :--- |
| **1** | Akses Antarmuka SPA Katalog Buku | `GET /perpus/katalog-api` | Status HTTP 200, konten teks judul dan tabel katalog ter-render sempurna | **PASS** | Tampilan client SPA responsif dan bersih |
| **2** | Pengambilan Data Buku via REST API | `GET /api/buku` | Status HTTP 200, format JSON valid dengan field status, pesan, dan data array | **PASS** | Data terambil dari MySQL `db_eperpustakaan` |
| **3** | Input Buku Baru Valid (Positive Test) | `POST /api/buku` dengan data kode unik, judul, penulis, stok | Status HTTP 201 Created, record tersimpan di basis data tabel `bukus` | **PASS** | Tercatat di database dan log sistem |
| **4** | Validasi Duplikasi Kode Buku (Negative Test) | `POST /api/buku` dengan `kode_buku` yang sudah ada | Status HTTP 422 Unprocessable Entity, mengembalikan pesan validasi gagal | **PASS** | Mencegah integritas data rusak |
| **5** | Simulasi Peminjaman Melebihi Batas (Exception Test) | `POST /api/buku/{id}/simulasi-pinjam` dengan `hari_pinjam: 20` | Status HTTP 400 Bad Request, Exception ditangkap, log warning tersimpan | **PASS** | Error handling try-catch bekerja sempurna |
| **6** | Akses Rute URL Tidak Terdaftar (404 Test) | `GET /perpus/alamat-pasti-tidak-ada-99999` | Status HTTP 404 Not Found, memuat view kustom `errors/404.blade.php` | **PASS** | Tidak membocorkan jejak debug Laravel |

---

## 4. Panduan Menjalankan Pengujian & Aplikasi

### Menjalankan Automated Test Latihan (Modul 16):
```bash
cd c:\xampp\htdocs\Pemrogramab_Web2_AufaWafiDhaifullah\belajar-laravel
php artisan test --filter NilaiAkademikTest
```

### Menjalankan Automated Test Tugas Mandiri (Modul 16):
```bash
cd c:\xampp\htdocs\Pemrogramab_Web2_AufaWafiDhaifullah\Modul_Pert_14-16\e-perpustakaan
php artisan test --filter PerpustakaanTest
```

### Menjalankan Aplikasi Tugas Mandiri di Browser:
```bash
cd c:\xampp\htdocs\Pemrogramab_Web2_AufaWafiDhaifullah\Modul_Pert_14-16\e-perpustakaan
php artisan serve --port=8002
```
Akses di peramban (browser):
- **Katalog API & SPA:** `http://127.0.0.1:8002/perpus/katalog-api`
- **Login Petugas / Anggota:** `http://127.0.0.1:8002/perpus/login`
- **Uji Halaman 404 Kustom:** `http://127.0.0.1:8002/perpus/halaman-ngawur-tes`
