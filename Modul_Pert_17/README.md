# Dokumentasi Praktikum Pemrograman Web 2 - Pertemuan 17
**Topik:** Membuat Laporan PDF (DomPDF), Export Excel (CSV UTF-8 BOM), & Cetak Web  
**Mahasiswa:** Aufa Wafi Dhaifullah  
**NIM:** 231011401814  
**Tools Pengembangan:** Visual Studio Code, XAMPP (Apache & MySQL Server), Composer, PowerShell  

---

## 1. Bagian A: Latihan Praktik (Laporan Kas & Transaksi Himpunan Mahasiswa)
Dikembangkan di dalam proyek `belajar-laravel` sesuai panduan modul PDF Pertemuan 17 (Halaman 6–19).

### A.1 File yang Dibuat & Diperbarui
1. **Package DomPDF:** `barryvdh/laravel-dompdf` diinstal melalui Composer.
2. **Controller:** `app/Http/Controllers/LaporanController.php`
   - `index()`: Menampilkan data transaksi kas (`TRX-001` s.d. `TRX-005`) dengan filter kategori (`Semua`, `Pemasukan`, `Pengeluaran`) serta rekap pemasukan, pengeluaran, dan saldo akhir.
   - `exportPdf()`: Menghasilkan dokumen PDF A4 portrait menggunakan `Pdf::loadView('laporan_pdf', ...)` dengan dukungan `mode=stream` (Preview PDF) dan `mode=download` (Download PDF).
   - `exportExcel()`: Menghasilkan file `.csv` menggunakan `response()->streamDownload()` dengan header UTF-8 BOM (`\xEF\xBB\xBF`) dan pemisah titik koma (`;`) beserta baris total di bawah tabel.
3. **Views:**
   - `resources/views/laporan_index.blade.php`: Antarmuka tabel transaksi, filter kategori, tombol Preview PDF, Download PDF, Export Excel, dan tombol Cetak Langsung (`window.print()`) dengan `@media print` (`.no-print`).
   - `resources/views/laporan_pdf.blade.php`: Template resmi PDF dengan Kop Surat HIMATIF, tabel transaksi, saldo akhir, dan kolom tanda tangan Ketua Himpunan & Bendahara Umum.
4. **Routing:** `routes/web.php` prefix `/laporan` (`/`, `/pdf`, `/excel`).
5. **Testing:** `tests/Feature/LaporanTest.php` (`php artisan test --filter LaporanTest`).

---

## 2. Bagian B: Tugas Mandiri (Laporan Inventaris Koleksi E-Perpustakaan)
Diintegrasikan langsung ke dalam proyek terpadu `Modul_Pert_14-16/e-perpustakaan` dengan basis data MySQL `db_eperpustakaan`.

### B.1 Fitur yang Dibuat
1. **Package DomPDF:** `barryvdh/laravel-dompdf` diinstal pada `Modul_Pert_14-16/e-perpustakaan`.
2. **Controller:** `app/Http/Controllers/PerpusLaporanController.php`
   - Mengambil data koleksi buku secara langsung dari tabel `bukus` melalui Eloquent `Buku`.
   - Mendukung filter status ketersediaan stok: `Semua`, `Tersedia` (`stok > 0`), `Menipis` (`1 - 5`), dan `Habis` (`stok <= 0`).
   - `exportPdf()`: Preview & Download PDF resmi dengan Kop Surat UPT Perpustakaan Universitas, rekap total judul & total eksemplar fisik, serta kolom tanda tangan Kepala UPT Perpustakaan & Pustakawan Utama.
   - `exportExcel()`: Export CSV UTF-8 BOM yang sinkron dengan filter status aktif.
3. **Views:**
   - `resources/views/perpus_laporan.blade.php`: Halaman laporan dengan tipografi Plus Jakarta Sans, filter status stok, tombol Preview PDF, Download PDF, Export Excel (CSV), dan Cetak Langsung (`@media print` `.no-print`).
   - `resources/views/perpus_laporan_pdf.blade.php`: Template dokumen cetak PDF resmi perpustakaan.
4. **Routing:** `routes/web.php` prefix `/perpus/laporan` (`/`, `/pdf`, `/excel`).

---

## 3. Cara Menjalankan di Browser
- **Latihan 17 (`belajar-laravel`, port 8000):** `http://127.0.0.1:8000/laporan`
- **Tugas 17 (`e-perpustakaan`, port 8002):** `http://127.0.0.1:8002/perpus/laporan`
