# MODUL PERTEMUAN 14: AUTENTIKASI DAN OTORISASI PADA APLIKASI WEB

Dokumentasi lengkap untuk Latihan Praktik dan Tugas Mandiri Pertemuan 14 (Login, Registrasi, Role-Based Access Control).

---

## A. LATIHAN PRAKTIK: SISTEM PORTAL AKADEMIK MULTI-ROLE
Sesuai ketentuan, seluruh latihan praktik dikerjakan di dalam project utama:
📂 **Lokasi Project:** [`belajar-laravel/`](file:///c:/xampp/htdocs/Pemrogramab_Web2_AufaWafiDhaifullah/belajar-laravel)

### Komponen yang Dibuat:
1. **Migrasi Database & Model:**
   - Kolom `role` ditambahkan pada `database/migrations/0001_01_01_000000_create_users_table.php` (`default('mahasiswa')`).
   - Atribut `'role'` didaftarkan pada `$fillable` di [`app/Models/User.php`](file:///c:/xampp/htdocs/Pemrogramab_Web2_AufaWafiDhaifullah/belajar-laravel/app/Models/User.php).
2. **Middleware Otorisasi Role:**
   - [`app/Http/Middleware/CekRole.php`](file:///c:/xampp/htdocs/Pemrogramab_Web2_AufaWafiDhaifullah/belajar-laravel/app/Http/Middleware/CekRole.php) memvalidasi `Auth::user()->role === $role` (jika berbeda memicu `abort(403)`).
   - Didaftarkan alias `'role'` pada [`bootstrap/app.php`](file:///c:/xampp/htdocs/Pemrogramab_Web2_AufaWafiDhaifullah/belajar-laravel/bootstrap/app.php).
3. **Controller:** [`app/Http/Controllers/AuthController.php`](file:///c:/xampp/htdocs/Pemrogramab_Web2_AufaWafiDhaifullah/belajar-laravel/app/Http/Controllers/AuthController.php)
   - `tampilRegister()` & `prosesRegister()` (enkripsi `Hash::make()`).
   - `tampilLogin()` & `prosesLogin()` (verifikasi `Auth::attempt()`).
   - `dashboard()` & `logout()`.
4. **Views:**
   - [`resources/views/auth_register.blade.php`](file:///c:/xampp/htdocs/Pemrogramab_Web2_AufaWafiDhaifullah/belajar-laravel/resources/views/auth_register.blade.php)
   - [`resources/views/auth_login.blade.php`](file:///c:/xampp/htdocs/Pemrogramab_Web2_AufaWafiDhaifullah/belajar-laravel/resources/views/auth_login.blade.php)
   - [`resources/views/auth_dashboard.blade.php`](file:///c:/xampp/htdocs/Pemrogramab_Web2_AufaWafiDhaifullah/belajar-laravel/resources/views/auth_dashboard.blade.php)
5. **Panduan Pengujian di Browser (`php artisan serve` di `belajar-laravel`):**
   - **Registrasi Akun:** [http://127.0.0.1:8000/register](http://127.0.0.1:8000/register)
   - **Login:** [http://127.0.0.1:8000/login](http://127.0.0.1:8000/login)
   - **Dashboard (Wajib Login):** [http://127.0.0.1:8000/dashboard](http://127.0.0.1:8000/dashboard)
   - **Halaman Khusus Admin (403 jika role Mahasiswa):** [http://127.0.0.1:8000/panel-admin](http://127.0.0.1:8000/panel-admin)
   - **Halaman KRS Mahasiswa (403 jika role Admin):** [http://127.0.0.1:8000/krs-mahasiswa](http://127.0.0.1:8000/krs-mahasiswa)

---

## B. TUGAS MANDIRI: SISTEM AUTENTIKASI & HAK AKSES PORTAL E-PERPUSTAKAAN KAMPUS
Sesuai arahan agar praktis dan menggunakan satu database yang berkesinambungan, seluruh fitur tugas mandiri E-Perpustakaan untuk Pertemuan 14 s.d. 16 disatukan di dalam folder project terpadu:
📂 **Lokasi Project Terpadu:** [`Modul_Pert_14-16/e-perpustakaan/`](file:///c:/xampp/htdocs/Pemrogramab_Web2_AufaWafiDhaifullah/Modul_Pert_14-16/e-perpustakaan)  
🗄️ **Database MySQL:** `db_eperpustakaan` (Port 3306)

### Komponen yang Dibuat:
1. **Model & Database:**
   - Kolom `role` terdaftar pada tabel `users` (`$fillable` memuat `'role'`).
2. **Controller:** [`Modul_Pert_14-16/e-perpustakaan/app/Http/Controllers/PerpusAuthController.php`](file:///c:/xampp/htdocs/Pemrogramab_Web2_AufaWafiDhaifullah/Modul_Pert_14-16/e-perpustakaan/app/Http/Controllers/PerpusAuthController.php)
   - `register()` & `simpanRegister()`: Mendaftarkan akun anggota/pustakawan dengan enkripsi kata sandi `Hash::make()`.
   - `login()` & `cekLogin()`: Memvalidasi kredensial pengguna via `Auth::attempt()`.
   - `dashboard()`: Menampilkan dashboard utama.
   - `logout()`: Invalidate sesi dan regenerate token.
3. **Views:**
   - `resources/views/perpus_register.blade.php`: Form registrasi berfont Plus Jakarta Sans, pilihan role (*pustakawan* / *anggota*), dan proteksi `@csrf`.
   - `resources/views/perpus_login.blade.php`: Form login autentikasi bersih dan realistis.
   - `resources/views/perpus_dashboard.blade.php`: Profil nama, badge role, menu navigasi, dan form logout.
4. **Routing:** [`Modul_Pert_14/e-perpustakaan/routes/web.php`](file:///c:/xampp/htdocs/Pemrogramab_Web2_AufaWafiDhaifullah/Modul_Pert_14/e-perpustakaan/routes/web.php)
   - Grouping `Route::prefix('perpus')`.
   - Proteksi Middleware:
     - `/perpus/dashboard` &rarr; `middleware('auth')`
     - `/perpus/kelola-buku` &rarr; `middleware(['auth', 'role:pustakawan'])` (Akses ditolak 403 jika role *anggota*)
     - `/perpus/pinjam-buku` &rarr; `middleware(['auth', 'role:anggota'])` (Akses ditolak 403 jika role *pustakawan*)

---

## C. PANDUAN MENJALANKAN & MENGUJI TUGAS `e-perpustakaan`

1. Buka terminal baru dan masuk ke folder project tugas:
   ```bash
   cd c:\xampp\htdocs\Pemrogramab_Web2_AufaWafiDhaifullah\Modul_Pert_14\e-perpustakaan
   ```
2. Nyalakan server:
   ```bash
   php artisan serve --port=8002
   ```
   *(Gunakan port 8002 agar tidak bentrok dengan server modul lain)*

3. Buka di browser:
   - **Registrasi Akun Anggota/Pustakawan:** [http://127.0.0.1:8002/perpus/register](http://127.0.0.1:8002/perpus/register)
   - **Login Perpustakaan:** [http://127.0.0.1:8002/perpus/login](http://127.0.0.1:8002/perpus/login)
   - **Dashboard (Wajib Login):** [http://127.0.0.1:8002/perpus/dashboard](http://127.0.0.1:8002/perpus/dashboard)
   - **Kelola Buku (Khusus Pustakawan):** [http://127.0.0.1:8002/perpus/kelola-buku](http://127.0.0.1:8002/perpus/kelola-buku)
   - **Pinjam Buku (Khusus Anggota):** [http://127.0.0.1:8002/perpus/pinjam-buku](http://127.0.0.1:8002/perpus/pinjam-buku)
