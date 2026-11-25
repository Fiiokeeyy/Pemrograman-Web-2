# Dokumentasi Tugas Mandiri Terpadu - E-Perpustakaan Kampus (Pertemuan 14 s.d. 16)
**Mata Kuliah:** Pemrograman Web 2  
**Mahasiswa:** Aufa Wafi Dhaifullah  
**NIM:** 231011401814  
**Tools Pengembangan:** Visual Studio Code, XAMPP (Apache & MySQL Server), Terminal PowerShell / Git Bash  
**Database Server:** MySQL (`127.0.0.1:3306`, Database: `db_eperpustakaan`, User: `root`, Password: none)

---

## 1. Ikhtisar Proyek Terpadu E-Perpustakaan
Sistem E-Perpustakaan ini merupakan satu kesatuan aplikasi terpadu yang menggabungkan seluruh capaian tugas dari **Pertemuan 14, 15, dan 16** dalam **1 folder project** dan **1 basis data MySQL (`db_eperpustakaan`)**:

1. **Pertemuan 14 (Autentikasi & Otorisasi Hak Akses):**
   - Registrasi & Login multi-role (`Pustakawan` dan `Anggota`).
   - Middleware `CekRole` untuk membatasi akses:
     - Halaman Kelola Buku (`/perpus/kelola-buku`): Khusus Pustakawan.
     - Halaman Peminjaman Mandiri (`/perpus/pinjam-buku`): Khusus Anggota.
   - Sesi profil dan tombol logout aman.
2. **Pertemuan 15 (RESTful API & Single Page Application):**
   - Model `Buku` dan Controller `Api\BukuApiController`.
   - Endpoint RESTful API lengkap: `GET`, `POST`, `PUT`, `DELETE` pada `/api/buku`.
   - Antarmuka web SPA interaktif pada `/perpus/katalog-api` dengan tipografi modern **Plus Jakarta Sans**, live search instan, dan form penambahan data real-time via Javascript `fetch()`.
3. **Pertemuan 16 (Testing, Robust Error Handling & Custom 404):**
   - Mekanisme `try-catch` pada seluruh endpoint API dengan pencatatan `Log::error` dan `Log::info` ke `storage/logs/laravel.log`.
   - Endpoint simulasi pinjam (`POST /api/buku/{id}/simulasi-pinjam`) dengan validasi denda keterlambatan jika masa pinjam > 14 hari atau stok habis.
   - Halaman kustom HTTP 404 bertema perpustakaan pada `resources/views/errors/404.blade.php`.
   - Automated Feature Test (`tests/Feature/PerpustakaanTest.php`) dengan 8 assertions yang lulus 100% (PASS).

---

## 2. Struktur Endpoint & Rute Aplikasi

| Metode | Endpoint URL | Fungsi & Hak Akses |
| :--- | :--- | :--- |
| `GET` | `http://127.0.0.1:8002/perpus/login` | Form login akun perpustakaan |
| `POST` | `http://127.0.0.1:8002/perpus/login` | Proses autentikasi sesi |
| `GET` | `http://127.0.0.1:8002/perpus/register` | Form pendaftaran akun baru |
| `POST` | `http://127.0.0.1:8002/perpus/register` | Simpan data user (role pustakawan/anggota) |
| `GET` | `http://127.0.0.1:8002/perpus/dashboard` | Dashboard utama pengguna login |
| `GET` | `http://127.0.0.1:8002/perpus/kelola-buku` | Panel kurasi katalog (Role: Pustakawan) |
| `GET` | `http://127.0.0.1:8002/perpus/pinjam-buku` | Formulir peminjaman (Role: Anggota) |
| `GET` | `http://127.0.0.1:8002/perpus/katalog-api` | Antarmuka SPA Konsumen REST API |
| `GET` | `http://127.0.0.1:8002/api/buku` | API JSON daftar seluruh buku |
| `POST` | `http://127.0.0.1:8002/api/buku` | API tambah buku baru (Status 201) |
| `POST` | `http://127.0.0.1:8002/api/buku/{id}/simulasi-pinjam` | API validasi pinjam & estimasi denda |
| `GET` | `http://127.0.0.1:8002/perpus/halaman-ngawur-tes` | Pengujian halaman kustom Error 404 |

---

## 3. Laporan Pengujian (QA & Debugging Report)

| No | Skenario Uji | Input / Aksi | Ekspektasi Output | Status |
| :---: | :--- | :--- | :--- | :---: |
| 1 | Akses Form Login | `GET /perpus/login` | Status 200 OK, form input email dan password tampil bersih | **PASS** |
| 2 | Registrasi Anggota Baru | `POST /perpus/register` | User tersimpan dengan bcrypt password, redirect ke login | **PASS** |
| 3 | Login & Otorisasi Role | `POST /perpus/login` | Berhasil login, diarahkan ke dashboard sesuai role | **PASS** |
| 4 | Akses SPA Katalog Buku | `GET /perpus/katalog-api` | Status 200 OK, tabel katalog memuat data via fetch API | **PASS** |
| 5 | Tambah Buku Baru (API) | `POST /api/buku` | Status 201 Created, record masuk ke database MySQL | **PASS** |
| 6 | Validasi Kode Duplikat | `POST /api/buku` (kode ada) | Status 422 Unprocessable Entity, pesan validasi tampil | **PASS** |
| 7 | Simulasi Denda Pinjam | `POST /api/.../simulasi-pinjam` | Status 400 Bad Request jika hari > 14, Exception tercatat di log | **PASS** |
| 8 | Halaman Tidak Terdaftar | `GET /perpus/url-ngawur` | Status 404 Not Found, memuat view custom `errors/404.blade.php` | **PASS** |

---

## 4. Panduan Menjalankan Proyek

```bash
# 1. Buka folder proyek
cd Modul_Pert_14-16/e-perpustakaan

# 2. Jalankan server Laravel
php artisan serve --port=8002

# 3. Jalankan pengujian otomatis (Automated Unit Test)
php artisan test
```

Akses di peramban (browser):
- Katalog SPA: `http://127.0.0.1:8002/perpus/katalog-api`
- Login Akun: `http://127.0.0.1:8002/perpus/login`
