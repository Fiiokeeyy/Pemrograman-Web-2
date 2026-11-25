# Kumpulan Latihan & Tugas Pemrograman Web 2

**Nama:** Aufa Wafi Dhaifullah  
**NIM:** 231011401814  
**Tools:** Visual Studio Code, XAMPP (Apache & MySQL), Composer, Git  

---

## Struktur Direktori Repository

| Folder | Keterangan | Database MySQL | Port |
| :--- | :--- | :--- | :---: |
| `Modul_Pert_3/` – `Modul_Pert_11/` | Latihan & Tugas PHP Dasar, MySQLi, & Session | - | Apache (`localhost`) |
| `UTS_AUFA_WAFI_DHAIFULLAH_231011401814/` | Project Ujian Tengah Semester (UTS) | - | Apache (`localhost`) |
| `belajar-laravel/` | **Latihan Praktik Laravel (Pertemuan 12 – 16)** | `db_belajar_laravel` | `8000` |
| `Modul_Pert_13/inventaris-lab/` | **Tugas Pertemuan 13:** Direktori & Inventaris Lab | `db_inventaris_lab` | `8001` |
| `Modul_Pert_14-16/e-perpustakaan/` | **Tugas Pertemuan 14 – 16:** Portal E-Perpustakaan | `db_eperpustakaan` | `8002` |
| `Modul_Pert_12/` – `Modul_Pert_16/` | Dokumentasi `README.md` masing-masing pertemuan | - | - |
| `Folder Modul/` | Materi PDF Perkuliahan Pertemuan 12 – 16 | - | - |

---

## Panduan Setup Setelah `git clone`

> **Catatan:** Folder `vendor/` dan file `.env` tidak ikut di-upload ke GitHub (standar keamanan Git & Laravel), sehingga perlu di-install dan disalin ulang setelah melakukan `git clone`.

### 1. Clone Repository & Nyalakan XAMPP
1. Buka terminal, lalu clone repository ke dalam folder `htdocs` XAMPP (misalnya `C:\xampp\htdocs\`):
   ```bash
   git clone <URL_REPOSITORY_GITHUB>
   cd Pemrogramab_Web2_AufaWafiDhaifullah
   ```
2. Buka **XAMPP Control Panel**, lalu klik **Start** pada **Apache** dan **MySQL**.
3. Buka `http://localhost/phpmyadmin` dan buat **3 database kosong**:
   - `db_belajar_laravel`
   - `db_inventaris_lab`
   - `db_eperpustakaan`

---

### 2. Setup Proyek Laravel

Lakukan langkah berikut untuk **setiap proyek Laravel**:

#### A. Latihan Praktik (`belajar-laravel`)
```powershell
cd belajar-laravel
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate --seed
composer serve
```
Akses di browser: `http://127.0.0.1:8000`

**Akun Uji Latihan Modul 14 (Seeder):**
- **Admin SIAKAD:** `admin@kampus.ac.id` (Password: `password123`)
- **Mahasiswa:** `mahasiswa@kampus.ac.id` (Password: `password123`)

#### B. Tugas Pertemuan 13 (`Modul_Pert_13/inventaris-lab`)
```powershell
cd Modul_Pert_13/inventaris-lab
composer install
copy .env.example .env
php artisan key:generate
composer serve
```
Akses di browser: `http://127.0.0.1:8001/laboratorium`

#### C. Tugas Pertemuan 14 – 16 (`Modul_Pert_14-16/e-perpustakaan`)
```powershell
cd Modul_Pert_14-16/e-perpustakaan
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate --seed
composer serve
```
Akses di browser: `http://127.0.0.1:8002/perpus/login`

**Akun Uji E-Perpustakaan (Seeder):**
- **Pustakawan:** `admin@perpus.ac.id` (Password: `password123`)
- **Anggota:** `aufa@mahasiswa.ac.id` (Password: `password123`)

---

### 3. Menjalankan Automated Test (PHPUnit)

Untuk menguji fitur secara otomatis di masing-masing folder proyek Laravel:
```powershell
php artisan test
```
