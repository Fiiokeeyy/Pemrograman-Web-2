# Dokumentasi Praktikum Pemrograman Web 2 - Pertemuan 15
**Topik:** RESTful API & Single Page Application (SPA) Interfacing pada Framework Laravel  
**Mahasiswa:** Aufa Wafi Dhaifullah  
**Tools Pengembangan:** Visual Studio Code, XAMPP (Apache & MySQL Server), Terminal PowerShell / Git Bash  
**Database Server:** MySQL (Port 3306, User: `root`, Password: none)

---

## 1. Ringkasan Modul 15
Pertemuan 15 berfokus pada implementasi arsitektur **RESTful API** di Laravel:
- Penyediaan endpoint RESTful berbasis resource controller (`index`, `store`, `show`, `update`, `destroy`) dengan format respons JSON standar HTTP.
- Penggunaan Laravel Sanctum / API routing bawaan Laravel (`routes/api.php`).
- Interfacing frontend dengan Javascript `fetch()` API untuk membangun antarmuka Single Page Application (SPA) yang reaktif, responsif, dan dinamis tanpa memuat ulang seluruh halaman (*page reload*).

---

## 2. Bagian A: Latihan Praktik (Ekosistem SIAKAD Kampus)
Latihan praktik dikembangkan di dalam direktori project utama `belajar-laravel` dengan database MySQL `db_belajar_laravel`.

### A.1 Struktur File yang Dibuat
1. **Migration Mahasiswa:** `database/migrations/2026_11_22_060000_create_mahasiswas_table.php`  
   Skema tabel `mahasiswas`: `id`, `nim` (string unik), `nama` (string), `jurusan` (string), `ipk` (decimal 3,2), `timestamps`.
2. **Model Mahasiswa:** `app/Models/Mahasiswa.php`  
   Atribut mass-assignable `$fillable = ['nim', 'nama', 'jurusan', 'ipk']`.
3. **API Controller:** `app/Http/Controllers/Api/MahasiswaApiController.php`  
   Mengimplementasikan CRUD RESTful lengkap dengan respons JSON berstruktur status, message, dan data.
4. **Routing API & Web:**
   - `routes/api.php`: `Route::apiResource('mahasiswa', MahasiswaApiController::class);`
   - `routes/web.php`: `Route::get('/client-mahasiswa', ...)`
5. **View Client:** `resources/views/client_mahasiswa.blade.php`  
   Antarmuka client SPA untuk menguji endpoint REST API menggunakan Javascript native `fetch()`. Tampilan dibuat 100% presisi mengikuti panduan modul PDF.

### A.2 Daftar Endpoint API Latihan
| Metode HTTP | Endpoint URL | Keterangan |
| :--- | :--- | :--- |
| `GET` | `http://127.0.0.1:8000/api/mahasiswa` | Mengambil seluruh data mahasiswa (JSON) |
| `POST` | `http://127.0.0.1:8000/api/mahasiswa` | Menambahkan data mahasiswa baru |
| `GET` | `http://127.0.0.1:8000/api/mahasiswa/{id}` | Menampilkan detail spesifik mahasiswa berdasarkan ID |
| `PUT/PATCH` | `http://127.0.0.1:8000/api/mahasiswa/{id}` | Memperbarui data mahasiswa |
| `DELETE` | `http://127.0.0.1:8000/api/mahasiswa/{id}` | Menghapus record mahasiswa dari database |
| `GET` | `http://127.0.0.1:8000/client-mahasiswa` | Antarmuka Client SPA Mahasiswa |

---

## 3. Bagian B: Tugas Mandiri (Portal E-Perpustakaan Kampus)
Tugas mandiri merupakan kelanjutan dari sistem E-Perpustakaan, disatukan secara terpadu di dalam folder `Modul_Pert_14-16/e-perpustakaan` dan menggunakan satu basis data MySQL `db_eperpustakaan`.

### B.1 Implementasi Fitur RESTful API Buku
1. **Migration Buku:** `database/migrations/2026_11_22_070000_create_bukus_table.php`  
   Skema tabel `bukus`: `id`, `kode_buku` (string unik), `judul_buku` (string), `penulis` (string), `stok` (integer), `timestamps`.
2. **Model Eloquent:** `app/Models/Buku.php`  
   Atribut mass-assignable `$fillable = ['kode_buku', 'judul_buku', 'penulis', 'stok']`.
3. **Controller API:** `app/Http/Controllers/Api/BukuApiController.php`  
   Menangani validasi input (`kode_buku` required/unique, `stok` integer min 0) dan menghasilkan response HTTP code yang tepat (`200 OK`, `201 Created`, `404 Not Found`, `422 Unprocessable Entity`).
4. **Routing API:**
   - `routes/api.php`: `Route::apiResource('buku', BukuApiController::class);`
   - `routes/web.php`: `Route::get('/perpus/katalog-api', ...)`
5. **Antarmuka Pengguna Interaktif & Modern:** `resources/views/perpus_katalog_api.blade.php`  
   - Menggunakan tipografi **Plus Jakarta Sans** berstandar enterprise.
   - Live Search realtime untuk menyaring judul atau penulis buku secara instan.
   - Form penambahan data modal-free yang efisien dan responsif.
   - Tombol aksi inline untuk hapus dan pembaruan data secara seamless.

### B.2 Daftar Endpoint API Tugas
| Metode HTTP | Endpoint URL | Keterangan |
| :--- | :--- | :--- |
| `GET` | `http://127.0.0.1:8002/api/buku` | Mendapatkan seluruh daftar koleksi pustaka |
| `POST` | `http://127.0.0.1:8002/api/buku` | Input buku baru ke basis data |
| `GET` | `http://127.0.0.1:8002/api/buku/{id}` | Detail koleksi buku berdasarkan ID |
| `PUT/PATCH` | `http://127.0.0.1:8002/api/buku/{id}` | Update data buku atau perubahan stok fisik |
| `DELETE` | `http://127.0.0.1:8002/api/buku/{id}` | Hapus data buku dari sistem |
| `GET` | `http://127.0.0.1:8002/perpus/katalog-api` | Tampilan Web SPA Manajemen Katalog Buku |

---

## 4. Panduan Menjalankan Project

### Menjalankan Latihan Praktik (Modul 15):
```bash
# 1. Buka folder latihan
cd belajar-laravel

# 2. Jalankan server Laravel
php artisan serve --port=8000

# 3. Buka di browser:
# http://127.0.0.1:8000/client-mahasiswa
```

### Menjalankan Tugas Mandiri Terpadu (Modul 14-16):
```bash
# 1. Buka folder tugas terpadu modul 14-16
cd Modul_Pert_14-16/e-perpustakaan

# 2. Jalankan server Laravel pada port 8002
php artisan serve --port=8002

# 3. Buka di browser:
# http://127.0.0.1:8002/perpus/katalog-api
# Atau login melalui http://127.0.0.1:8002/perpus/login untuk mengakses Dashboard
```
