# MODUL PERTEMUAN 13: PENGGUNAAN KONSEP MVC PADA FRAMEWORK LARAVEL

Dokumentasi lengkap untuk Latihan Praktik dan Tugas Mandiri Pertemuan 13.

---

## A. LATIHAN PRAKTIK: SISTEM KATALOG MATA KULIAH
Sesuai ketentuan, seluruh latihan praktik dikerjakan di dalam project utama:
📂 **Lokasi Project:** [`belajar-laravel/`](file:///c:/xampp/htdocs/Pemrogramab_Web2_AufaWafiDhaifullah/belajar-laravel)

### Komponen yang Dibuat:
1. **Model:** [`app/Models/MataKuliah.php`](file:///c:/xampp/htdocs/Pemrogramab_Web2_AufaWafiDhaifullah/belajar-laravel/app/Models/MataKuliah.php)
   - Method `semuaData()` dan `cariKode($kode)`.
2. **Controller:** [`app/Http/Controllers/MataKuliahController.php`](file:///c:/xampp/htdocs/Pemrogramab_Web2_AufaWafiDhaifullah/belajar-laravel/app/Http/Controllers/MataKuliahController.php)
   - Method `index()` (menghitung total 12 SKS) dan `detail($kode)` (dengan `abort(404)`).
3. **Views:**
   - [`resources/views/matakuliah_index.blade.php`](file:///c:/xampp/htdocs/Pemrogramab_Web2_AufaWafiDhaifullah/belajar-laravel/resources/views/matakuliah_index.blade.php)
   - [`resources/views/matakuliah_detail.blade.php`](file:///c:/xampp/htdocs/Pemrogramab_Web2_AufaWafiDhaifullah/belajar-laravel/resources/views/matakuliah_detail.blade.php)
4. **URL Pengujian Praktik:**
   - [http://127.0.0.1:8000/matakuliah](http://127.0.0.1:8000/matakuliah)
   - [http://127.0.0.1:8000/matakuliah/IF201](http://127.0.0.1:8000/matakuliah/IF201)
   - [http://127.0.0.1:8000/matakuliah/IF305](http://127.0.0.1:8000/matakuliah/IF305)
   - [http://127.0.0.1:8000/matakuliah/IF999](http://127.0.0.1:8000/matakuliah/IF999) *(404 Test)*

---

## B. TUGAS MANDIRI: SISTEM INFORMASI DIREKTORI & INVENTARIS LABORATORIUM KOMPUTER KAMPUS
Sesuai arahan agar rapi dan tidak tercecer, project tugas mandiri tersimpan di dalam folder modul:
📂 **Lokasi Project:** [`Modul_Pert_13/inventaris-lab/`](file:///c:/xampp/htdocs/Pemrogramab_Web2_AufaWafiDhaifullah/Modul_Pert_13/inventaris-lab)

### Penerapan Arsitektur MVC Murni:
1. **Model:** [`Modul_Pert_13/inventaris-lab/app/Models/Laboratorium.php`](file:///c:/xampp/htdocs/Pemrogramab_Web2_AufaWafiDhaifullah/Modul_Pert_13/inventaris-lab/app/Models/Laboratorium.php)
   - Menyimpan 5 data ruang lab (`LAB-01` s/d `LAB-05`) dengan atribut: `kode_lab`, `nama_lab`, `penanggung_jawab`, `kapasitas_pc`, `status`, dan `fasilitas`.
   - Method wajib: `ambilSemuaLab()`, `cariKodeLab($kode)`, dan `filterBerdasarkanStatus($status)`.

2. **Controller:** [`Modul_Pert_13/inventaris-lab/app/Http/Controllers/LaboratoriumController.php`](file:///c:/xampp/htdocs/Pemrogramab_Web2_AufaWafiDhaifullah/Modul_Pert_13/inventaris-lab/app/Http/Controllers/LaboratoriumController.php)
   - `index()`: Mengambil seluruh data lab, menghitung total kapasitas PC (175 Unit), dan mengirim ke view `lab_index`.
   - `statusLab($status = 'Tersedia')`: Memfilter lab berdasarkan status ('Tersedia' / 'Sedang Maintenance') dan menghitung unit PC hasil filter.
   - `detail($kode)`: Mengambil spesifikasi lab dan memicu `abort(404)` jika kode tidak valid.

3. **Views:**
   - [`Modul_Pert_13/inventaris-lab/resources/views/lab_index.blade.php`](file:///c:/xampp/htdocs/Pemrogramab_Web2_AufaWafiDhaifullah/Modul_Pert_13/inventaris-lab/resources/views/lab_index.blade.php):
     - Navigasi filter tab (*Semua Lab*, *Lab Tersedia*, *Sedang Maintenance*).
     - Kotak informasi akumulasi total unit PC.
     - Tabel responsif dengan directive `@forelse`, nomor urut `{{ $loop->iteration }}`, dan badge status (Hijau untuk *Tersedia*, Merah untuk *Sedang Maintenance*).
   - [`Modul_Pert_13/inventaris-lab/resources/views/lab_detail.blade.php`](file:///c:/xampp/htdocs/Pemrogramab_Web2_AufaWafiDhaifullah/Modul_Pert_13/inventaris-lab/resources/views/lab_detail.blade.php):
     - Kartu detail spesifikasi laboratorium, kapasitas, status, rincian hardware fasilitas, dan tombol kembali.

4. **Routing:** [`Modul_Pert_13/inventaris-lab/routes/web.php`](file:///c:/xampp/htdocs/Pemrogramab_Web2_AufaWafiDhaifullah/Modul_Pert_13/inventaris-lab/routes/web.php)
   - Murni memanggil Controller (`[LaboratoriumController::class, '...']`) tanpa logika array atau HTML.

---

## C. PANDUAN MENJALANKAN & MENGUJI PROJECT TUGAS

1. Buka terminal baru dan masuk ke folder project tugas:
   ```bash
   cd c:\xampp\htdocs\Pemrogramab_Web2_AufaWafiDhaifullah\Modul_Pert_13\inventaris-lab
   ```
2. Nyalakan server:
   ```bash
   php artisan serve --port=8001
   ```
   *(Gunakan port 8001 jika port 8000 masih menjalankan `belajar-laravel`)*

3. Akses URL di browser:
   - **Semua Lab:** [http://127.0.0.1:8001/laboratorium](http://127.0.0.1:8001/laboratorium) *(Menampilkan 5 lab & 175 PC)*
   - **Filter Tersedia:** [http://127.0.0.1:8001/laboratorium/status/Tersedia](http://127.0.0.1:8001/laboratorium/status/Tersedia) *(Menampilkan 3 lab & 115 PC)*
   - **Filter Maintenance:** [http://127.0.0.1:8001/laboratorium/status/Maintenance](http://127.0.0.1:8001/laboratorium/status/Maintenance) *(Menampilkan 2 lab & 60 PC)*
   - **Detail Lab-01:** [http://127.0.0.1:8001/laboratorium/detail/LAB-01](http://127.0.0.1:8001/laboratorium/detail/LAB-01)
   - **Detail Lab-04:** [http://127.0.0.1:8001/laboratorium/detail/LAB-04](http://127.0.0.1:8001/laboratorium/detail/LAB-04)
   - **Uji Coba Kode Acak (404):** [http://127.0.0.1:8001/laboratorium/detail/LAB-99](http://127.0.0.1:8001/laboratorium/detail/LAB-99)
