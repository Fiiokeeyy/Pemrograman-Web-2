# MODUL PERTEMUAN 12 - PENGENALAN FRAMEWORK LARAVEL

Proyek praktik dan tugas untuk Modul 12 (dan pertemuan-pertemuan berikutnya) berada di dalam folder proyek Laravel:
`c:\xampp\htdocs\Pemrogramab_Web2_AufaWafiDhaifullah\belajar-laravel`

---

### A. LATIHAN PRAKTIK (Praktik 1 s/d 6 & Mini Project)
1. **Praktik 1:** `GET /salam` & `GET /info-kampus`
2. **Praktik 2:** `GET /mahasiswa/{nama}` & `GET /nilai/{matkul}/{skor}`
3. **Praktik 3:** `GET /katalog/{kategori?}`
4. **Praktik 4:** `GET /cek-nim/{nim}` (Filter angka dengan regex where)
5. **Praktik 5:** `GET /biodata` (View: `resources/views/biodata.blade.php`)
6. **Praktik 6:** `GET /admin/dosen`, `GET /admin/jadwal`, dan Fallback 404 Kustom
7. **Proyek Mini Terpadu (Portal Perpustakaan):**
   - `GET /perpustakaan` (View: `resources/views/perpus_beranda.blade.php`)
   - `GET /perpustakaan/koleksi` (View: `resources/views/perpus_koleksi.blade.php`)
   - `GET /perpustakaan/buku/{judul}`

---

### B. TUGAS MANDIRI (Prototipe Sistem Informasi Klinik Kesehatan Kampus)
Sesuai spesifikasi kasus di modul halaman 23-24:
1. `GET /klinik` &rarr; View: `resources/views/klinik_utama.blade.php` (Nama Klinik, Jam Operasional, Kepala Klinik, Navigasi)
2. `GET /klinik/layanan` &rarr; View: `resources/views/klinik_layanan.blade.php` (Poli Umum, Poli Gigi, Poli Konseling)
3. `GET /klinik/poli/{nama_poli?}` &rarr; Parameter opsional dinamis (Poli Umum sebagai default)
4. `GET /klinik/antrean/{nomor}` &rarr; Parameter wajib khusus angka dengan `->where('nomor', '[0-9]+')`
5. `GET /klinik/kontak` &rarr; View: `resources/views/klinik_kontak.blade.php` (Nomor ambulans darurat, email klinik, tombol kembali)

---

### Cara Menjalankan & Preview di Browser:
1. Masuk ke terminal proyek:
   ```bash
   cd c:\xampp\htdocs\Pemrogramab_Web2_AufaWafiDhaifullah\belajar-laravel
   ```
2. Jalankan server:
   ```bash
   php artisan serve
   ```
3. Akses URL tugas klinik di browser:
   - [http://127.0.0.1:8000/klinik](http://127.0.0.1:8000/klinik)
   - [http://127.0.0.1:8000/klinik/layanan](http://127.0.0.1:8000/klinik/layanan)
   - [http://127.0.0.1:8000/klinik/poli/Gigi](http://127.0.0.1:8000/klinik/poli/Gigi)
   - [http://127.0.0.1:8000/klinik/poli](http://127.0.0.1:8000/klinik/poli) *(Default)*
   - [http://127.0.0.1:8000/klinik/antrean/101](http://127.0.0.1:8000/klinik/antrean/101) *(Validasi angka)*
   - [http://127.0.0.1:8000/klinik/kontak](http://127.0.0.1:8000/klinik/kontak)
