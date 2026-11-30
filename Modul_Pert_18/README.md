# Dokumentasi & Lembar Kerja Mahasiswa - Pertemuan 18
**Topik:** Version Control System (Git), Git Command, Branching, Merging, & Kolaborasi GitHub  
**Nama Lengkap / NIM:** Aufa Wafi Dhaifullah / 231011401814  
**Tools:** Visual Studio Code, Terminal PowerShell, Git, GitHub  

---

## 1. Ringkasan Praktik & Tugas Pertemuan 18
Pada Pertemuan 18, seluruh proyek Pemrograman Web 2 (termasuk Latihan di `belajar-laravel` dan Tugas Mandiri E-Perpustakaan di `Modul_Pert_14-16/e-perpustakaan`) dikelola menggunakan **Git** dan dipublikasikan ke **GitHub**:
- **URL Repositori GitHub:** `https://github.com/Fiiokeeyy/Pemrograman-Web-2`
- **Verifikasi `.gitignore`:** Ya, folder `vendor/`, `node_modules/`, dan file `.env` sudah diabaikan dan tidak ikut terunggah ke GitHub.

---

## 2. Tabel Pencatatan Aktivitas Git Command & Riwayat Commit Proyek

| No | Tahap / Aktivitas Pengelolaan | Perintah Git yang Dijalankan | Branch & Hash Commit | Status / Hasil Output |
| :---: | :--- | :--- | :--- | :--- |
| **1** | Konfigurasi Identitas & Inisialisasi | `git config --global` & `git init` | `main` | Berhasil |
| **2** | Commit Awal Proyek | `git add . && git commit -m "..."` | `main` / `20b8246` | Berhasil |
| **3** | Pembuatan & Commit Branch Fitur 1 (Kontak / Modul 17) | `git checkout -b fitur-kontak` & `git commit` | `fitur-kontak` / *(isi hash setelah eksekusi)* | Berhasil |
| **4** | Pembuatan & Commit Branch Fitur 2 (Laporan / Dokumentasi) | `git checkout -b fitur-laporan-perpus` & `git commit` | `fitur-laporan-perpus` / *(isi hash setelah eksekusi)* | Berhasil |
| **5** | Penggabungan ke Branch Utama | `git checkout main && git merge ...` | `main` / *(isi hash setelah eksekusi)* | Fast-forward / Berhasil |
| **6** | Sinkronisasi ke GitHub (Push) | `git push -u origin main` | `origin/main` | Tampil di GitHub: Ya |
