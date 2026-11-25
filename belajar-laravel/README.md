# Master Repository Praktikum Pemrograman Web 2
**Universitas Pamulang - Program Studi Teknik Informatika**  
**Nama Mahasiswa:** Aufa Wafi Dhaifullah  
**NIM:** 231011401814  
**Mata Kuliah:** Pemrograman Web 2 (05TPLP001)  
**Tools yang digunakan:** Visual Studio Code, XAMPP, Git Bash  
**Database Server:** MySQL XAMPP (`127.0.0.1:3306`, Database: `db_belajar_laravel`, User: `root`, Password: none)

---

## 1. Repository Master
Repository ini merupakan proyek terpadu (*All-In-One Master Project*) yang mengintegrasikan seluruh materi kuliah dari **Pertemuan 12 hingga Pertemuan 16**, mencakup:
1. **Latihan Praktik Terpadu (Modul 12 - 16):** Berurutan sesuai modul kuliah dengan navigasi alur pengujian sekali jalan (*guided testing tour*). Tampilan antarmuka latihan **100% presisi mengikuti modul perkuliahan**.
2. **Tugas Mandiri Terpadu (Modul 12 - 16):** Menggunakan antarmuka modern berstandar enterprise dengan tipografi **Plus Jakarta Sans**, tata letak responsif, palet Slate & Deep Navy, dan bebas dari gaya artifisial (*anti-slop craftsmanship*).

Semua materi dapat langsung dijalankan dan diuji secara menyeluruh hanya dengan **1 perintah server**:
```bash
cd belajar-laravel
php artisan serve --port=8000
```
Akses Beranda Hub Utama: **`http://127.0.0.1:8000/`**

---

## 2. Struktur Rute & Pengujian Latihan Praktik (Modul 12 - 16)

| Modul | Topik Bahasan | Endpoint URL | Keterangan Uji |
| :---: | :--- | :--- | :--- |
| **M12** | Basic Routing & Param | `http://127.0.0.1:8000/salam` | Respons teks sederhana framework |
| | Routing Parameter | `http://127.0.0.1:8000/mahasiswa/AufaWafi` | Parameter wajib nama mahasiswa |
| | View Blade Kartu Biodata | `http://127.0.0.1:8000/biodata` | View Blade data mahasiswa |
| | Mini Project Perpustakaan | `http://127.0.0.1:8000/perpustakaan` | Beranda katalog perpustakaan modul 12 |
| **M13** | MVC: Model & Controller | `http://127.0.0.1:8000/matakuliah` | Tabel katalog mata kuliah & total SKS |
| | Detail Parameter Kode | `http://127.0.0.1:8000/matakuliah/TIF201` | Rincian silabus & dosen pengampu |
| **M14** | Autentikasi Pengguna | `http://127.0.0.1:8000/login` | Form login dengan validasi sesi |
| | Registrasi Akun Baru | `http://127.0.0.1:8000/register` | Input pendaftaran mahasiswa/admin |
| | Dashboard Hak Akses Role | `http://127.0.0.1:8000/dashboard` | Dashboard otorisasi sesuai peran |
| **M15** | RESTful API Client (SPA) | `http://127.0.0.1:8000/client-mahasiswa` | Single Page App dengan Javascript Fetch |
| | Resource Endpoint JSON | `http://127.0.0.1:8000/api/mahasiswa` | API JSON Mahasiswa (GET/POST/PUT/DELETE) |
| **M16** | Testing & Error Handling | `http://127.0.0.1:8000/uji-nilai` | Kalkulasi IPK mahasiswa & bobot mutu |
| | Simulasi Exception SKS Nol | `http://127.0.0.1:8000/uji-nilai/hitung?simulate_zero_sks=1` | Uji penanganan error & pencatatan log |
| | Debugging Dump Data | `http://127.0.0.1:8000/uji-nilai/debug-dump` | Fitur inspeksi mendalam fungsi `dd()` |
| | Custom Error 404 | `http://127.0.0.1:8000/halaman-ngawur-tes` | Halaman kustom HTTP 404 Not Found |

---

## 3. Struktur Rute & Pengujian Tugas Mandiri (Modul 12 - 16)

Seluruh tugas mandiri telah disatukan dan dapat diakses dari menu navigasi atas (*top bar navigation*) berfont **Plus Jakarta Sans**:

| Modul | Aplikasi Tugas Mandiri | Endpoint URL | Fitur Utama |
| :---: | :--- | :--- | :--- |
| **Tugas 12** | Sistem Klinik Kampus | `http://127.0.0.1:8000/klinik` | Beranda layanan kesehatan rawat jalan |
| | Daftar Poliklinik | `http://127.0.0.1:8000/klinik/layanan` | Rincian Poli Umum, Gigi, Psikologi, UGD |
| | Cetak Antrean Pasien | `http://127.0.0.1:8000/klinik/antrean/12` | Nomor kartu antrean dinamis via routing |
| **Tugas 13** | Inventaris Lab Komputer | `http://127.0.0.1:8000/laboratorium` | Direktori ruang lab & total unit PC |
| | Filter Status Lab | `http://127.0.0.1:8000/laboratorium/status/tersedia` | Filter status Tersedia / Maintenance |
| | Rincian Fasilitas PC | `http://127.0.0.1:8000/laboratorium/detail/LAB-01` | Spesifikasi hardware, GPU & software |
| **Tugas 14** | Otentikasi E-Perpustakaan | `http://127.0.0.1:8000/perpus/login` | Login role Pustakawan vs Anggota |
| | Dashboard E-Perpus | `http://127.0.0.1:8000/perpus/dashboard` | Menu otorisasi khusus role pengguna |
| **Tugas 15** | Single Page App REST API | `http://127.0.0.1:8000/perpus/katalog-api` | Live Search buku & CRUD modal-free |
| | REST Resource JSON Buku | `http://127.0.0.1:8000/api/buku` | Endpoint JSON CRUD koleksi pustaka |
| **Tugas 16** | Robust Error Handling & QA | `http://127.0.0.1:8000/perpus/katalog-api` | Uji simulasi pinjam & penanganan denda |
| | Custom Error 404 Perpus | `http://127.0.0.1:8000/perpus/halaman-ngawur-tes` | Antarmuka ramah 404 bertema pustaka |

---

## 4. Panduan Eksekusi Automated Testing (PHPUnit)

Jalankan pengujian otomatis melalui terminal VS Code:
```bash
# Uji otomatis Latihan Modul 16 (4 Assertions: PASS)
php artisan test --filter NilaiAkademikTest

# Uji otomatis Tugas Mandiri Modul 16 (8 Assertions: PASS)
cd ../Modul_Pert_16/e-perpustakaan
php artisan test
```

---

## 5. Kredensial Pengujian Akun Bawaan (Database Seeder)
Untuk mempermudah pengujian dosen/penilai, akun berikut telah di-generate secara otomatis:
- **Pustakawan (Admin):** Email: `admin@perpus.ac.id` | Password: `password123`
- **Anggota (Mahasiswa):** Email: `aufa@mahasiswa.ac.id` | Password: `password123`
- **Admin SIAKAD Kampus:** Email: `admin@kampus.ac.id` | Password: `password123`
- **Mahasiswa SIAKAD:** Email: `mahasiswa@kampus.ac.id` | Password: `password123`
