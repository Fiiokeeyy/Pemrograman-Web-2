<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Praktikum & Panduan Pengujian - Pemrograman Web 2</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-page: #f8fafc;
            --bg-surface: #ffffff;
            --border: #e2e8f0;
            --border-hover: #cbd5e1;
            --text-main: #0f172a;
            --text-secondary: #475569;
            --text-muted: #64748b;
            --primary: #1e3a8a;
            --primary-hover: #1e40af;
            --accent: #2563eb;
            --success-text: #15803d;
            --success-bg: #f0fdf4;
            --success-border: #bbf7d0;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            background-color: var(--bg-page);
            color: var(--text-main);
            min-height: 100vh;
            line-height: 1.5;
        }

        .container {
            max-width: 1140px;
            margin: 0 auto;
            padding: 32px 20px 60px 20px;
        }

        .top-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: #0f172a;
            color: #ffffff;
            padding: 12px 20px;
            border-radius: 8px;
            margin-bottom: 24px;
            font-size: 13px;
            flex-wrap: wrap;
            gap: 12px;
        }

        .meta-pill {
            background-color: #1e293b;
            border: 1px solid #334155;
            padding: 4px 10px;
            border-radius: 4px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .status-dot-active {
            width: 8px;
            height: 8px;
            background-color: #22c55e;
            border-radius: 50%;
            display: inline-block;
        }

        .hero {
            background-color: var(--bg-surface);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 32px 36px;
            margin-bottom: 28px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }

        .hero-text h1 {
            font-size: 24px;
            font-weight: 800;
            color: var(--text-main);
            letter-spacing: -0.02em;
            margin-bottom: 6px;
        }

        .hero-text p {
            font-size: 14px;
            color: var(--text-secondary);
            max-width: 620px;
            line-height: 1.6;
        }

        .guided-tour-box {
            background-color: #eff6ff;
            border: 1px solid #bfdbfe;
            border-radius: 8px;
            padding: 18px;
            text-align: right;
            max-width: 320px;
            width: 100%;
        }

        .guided-tour-box h3 {
            font-size: 14px;
            font-weight: 700;
            color: #1e3a8a;
            margin-bottom: 4px;
        }

        .guided-tour-box p {
            font-size: 12px;
            color: #3b82f6;
            margin-bottom: 12px;
        }

        .btn-tour {
            display: inline-block;
            background-color: #1e3a8a;
            color: #ffffff;
            padding: 9px 16px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            transition: background-color 0.15s ease;
        }

        .btn-tour:hover {
            background-color: #1e40af;
        }

        .section-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 16px;
            border-bottom: 1px solid var(--border);
            padding-bottom: 10px;
        }

        .section-header h2 {
            font-size: 18px;
            font-weight: 700;
            color: var(--text-main);
            letter-spacing: -0.01em;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .badge-count {
            background-color: #e2e8f0;
            color: #475569;
            font-size: 11px;
            font-weight: 700;
            padding: 2px 8px;
            border-radius: 4px;
        }

        .cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 18px;
            margin-bottom: 36px;
        }

        .portal-card {
            background-color: var(--bg-surface);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 22px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
            transition: border-color 0.15s ease;
        }

        .portal-card:hover {
            border-color: var(--accent);
        }

        .card-top {
            margin-bottom: 16px;
        }

        .card-tag {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding: 3px 8px;
            border-radius: 4px;
            display: inline-block;
            margin-bottom: 8px;
        }

        .tag-blue { background-color: #e0f2fe; color: #0369a1; }
        .tag-green { background-color: #dcfce7; color: #15803d; }
        .tag-purple { background-color: #f3e8ff; color: #7e22ce; }
        .tag-amber { background-color: #fef3c7; color: #b45309; }

        .card-title {
            font-size: 16px;
            font-weight: 700;
            color: var(--text-main);
            margin-bottom: 6px;
        }

        .card-desc {
            font-size: 13px;
            color: var(--text-secondary);
            line-height: 1.5;
            margin-bottom: 12px;
        }

        .links-list {
            display: flex;
            flex-direction: column;
            gap: 6px;
            background-color: #f8fafc;
            border: 1px solid var(--border);
            padding: 10px 12px;
            border-radius: 6px;
        }

        .link-item {
            font-size: 12px;
            color: var(--text-secondary);
            text-decoration: none;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 4px 6px;
            border-radius: 4px;
            transition: background-color 0.15s ease;
        }

        .link-item:hover {
            background-color: #eff6ff;
            color: var(--accent);
        }

        .link-item code {
            font-family: monospace;
            font-size: 11px;
            color: #64748b;
        }

        .card-footer {
            margin-top: 16px;
            padding-top: 14px;
            border-top: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .btn-open {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 14px;
            font-size: 12px;
            font-weight: 600;
            border-radius: 6px;
            text-decoration: none;
            color: #ffffff;
            background-color: var(--primary);
            transition: background-color 0.15s ease;
        }

        .btn-open:hover {
            background-color: var(--primary-hover);
        }

        .cheatsheet-card {
            background-color: #0f172a;
            color: #f8fafc;
            border-radius: 8px;
            padding: 24px;
            margin-top: 20px;
        }

        .cheatsheet-card h3 {
            font-size: 15px;
            font-weight: 700;
            color: #38bdf8;
            margin-bottom: 8px;
        }

        .cheatsheet-card p {
            font-size: 13px;
            color: #94a3b8;
            margin-bottom: 14px;
        }

        .code-row {
            background-color: #1e293b;
            border: 1px solid #334155;
            padding: 10px 14px;
            border-radius: 6px;
            font-family: monospace;
            font-size: 13px;
            color: #e2e8f0;
            margin-bottom: 8px;
        }

        @media (max-width: 768px) {
            .hero {
                flex-direction: column;
                align-items: flex-start;
            }
            .guided-tour-box {
                text-align: left;
                max-width: 100%;
            }
            .cards-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Top Status Meta -->
        <div class="top-meta">
            <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                <span><strong>Mahasiswa:</strong> Aufa Wafi Dhaifullah (231011401814)</span>
                <span>&bull;</span>
                <span><strong>Mata Kuliah:</strong> Pemrograman Web 2 (07TPLP017)</span>
            </div>
            <div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
                <span class="meta-pill">
                    <span class="status-dot-active"></span>
                    MySQL XAMPP (db_belajar_laravel:3306)
                </span>
                <span class="meta-pill">Laravel v11.x &middot; Port 8000</span>
            </div>
        </div>

        <!-- Hero Section -->
        <div class="hero">
            <div class="hero-text">
                <h1>Portal Latihan Praktik Pemrograman Web 2</h1>
                <p>
                    Kumpulan modul <strong>Latihan Praktik (Pertemuan 12 s.d. 16)</strong>
                </p>
            </div>
            <div class="guided-tour-box">
                <h3>Uji Alur Latihan Sekali Jalan</h3>
                <a href="{{ url('/biodata') }}" class="btn-tour">Gas Mulai Alur Latihan &raquo;</a>
            </div>
        </div>

        <!-- Section 1: LATIHAN PRAKTIK -->
        <div class="section-header">
            <h2>
                <span>LATIHAN PRAKTIK (MODUL 12 - 16)</span>
                <span class="badge-count">5 Modul</span>
            </h2>
        </div>

        <div class="cards-grid">
            <!-- Modul 12 Latihan -->
            <div class="portal-card">
                <div class="card-top">
                    <span class="card-tag tag-blue">Pertemuan 12</span>
                    <div class="card-title">Routing & Mini Project Perpustakaan</div>
                    <div class="card-desc">
                        Pengenalan basic routing, parameter wajib (NIM/Nama), view Blade biodata, dan mini project katalog perpustakaan.
                    </div>
                    <div class="links-list">
                        <a href="{{ url('/salam') }}" class="link-item"><span>Route Salam Teks</span> <code>/salam</code></a>
                        <a href="{{ url('/mahasiswa/AufaWafi') }}" class="link-item"><span>Route Param Mahasiswa</span> <code>/mahasiswa/{nama}</code></a>
                        <a href="{{ url('/biodata') }}" class="link-item"><span>View Kartu Biodata</span> <code>/biodata</code></a>
                        <a href="{{ url('/perpustakaan') }}" class="link-item"><span>Beranda Mini Perpus</span> <code>/perpustakaan</code></a>
                    </div>
                </div>
                <div class="card-footer">
                    <span style="font-size: 12px; color: var(--text-muted);">Status: Terverifikasi</span>
                    <a href="{{ url('/biodata') }}" class="btn-open">Buka Biodata &rarr;</a>
                </div>
            </div>

            <!-- Modul 13 Latihan -->
            <div class="portal-card">
                <div class="card-top">
                    <span class="card-tag tag-green">Pertemuan 13</span>
                    <div class="card-title">MVC: Katalog Mata Kuliah</div>
                    <div class="card-desc">
                        Implementasi arsitektur Model MataKuliah, MataKuliahController, serta view tabel katalog dan rincian silabus matkul.
                    </div>
                    <div class="links-list">
                        <a href="{{ url('/matakuliah') }}" class="link-item"><span>Daftar Seluruh Mata Kuliah</span> <code>/matakuliah</code></a>
                        <a href="{{ url('/matakuliah/TIF201') }}" class="link-item"><span>Detail Mata Kuliah TIF201</span> <code>/matakuliah/TIF201</code></a>
                        <a href="{{ url('/matakuliah/TIF302') }}" class="link-item"><span>Detail Mata Kuliah TIF302</span> <code>/matakuliah/TIF302</code></a>
                    </div>
                </div>
                <div class="card-footer">
                    <span style="font-size: 12px; color: var(--text-muted);">Status: Terverifikasi</span>
                    <a href="{{ url('/matakuliah') }}" class="btn-open">Buka Katalog &rarr;</a>
                </div>
            </div>

            <!-- Modul 14 Latihan -->
            <div class="portal-card">
                <div class="card-top">
                    <span class="card-tag tag-purple">Pertemuan 14</span>
                    <div class="card-title">Autentikasi & Otorisasi Role</div>
                    <div class="card-desc">
                        Login, Register, Dashboard profil, serta middleware pembagian hak akses ruang server admin vs pengisian KRS mahasiswa.
                    </div>
                    <div class="links-list">
                        <a href="{{ url('/login') }}" class="link-item"><span>Form Login SIAKAD</span> <code>/login</code></a>
                        <a href="{{ url('/register') }}" class="link-item"><span>Form Register Akun</span> <code>/register</code></a>
                        <a href="{{ url('/dashboard') }}" class="link-item"><span>Dashboard Mahasiswa</span> <code>/dashboard</code></a>
                    </div>
                </div>
                <div class="card-footer">
                    <span style="font-size: 12px; color: var(--text-muted);">Akun: admin / mhs</span>
                    <a href="{{ url('/login') }}" class="btn-open">Buka Login &rarr;</a>
                </div>
            </div>

            <!-- Modul 15 Latihan -->
            <div class="portal-card">
                <div class="card-top">
                    <span class="card-tag tag-blue">Pertemuan 15</span>
                    <div class="card-title">RESTful API Client Mahasiswa</div>
                    <div class="card-desc">
                        Aplikasi Single Page Application (SPA) yang mengonsumsi endpoint RESTful API <code>/api/mahasiswa</code> dengan tata letak form & tombol simpan yang presisi.
                    </div>
                    <div class="links-list">
                        <a href="{{ url('/client-mahasiswa') }}" class="link-item"><span>Web Client SPA Mahasiswa</span> <code>/client-mahasiswa</code></a>
                        <a href="{{ url('/api/mahasiswa') }}" target="_blank" class="link-item"><span>Endpoint JSON API</span> <code>/api/mahasiswa</code></a>
                    </div>
                </div>
                <div class="card-footer">
                    <span style="font-size: 12px; color: var(--text-muted);">Status: Terverifikasi</span>
                    <a href="{{ url('/client-mahasiswa') }}" class="btn-open">Buka Client &rarr;</a>
                </div>
            </div>

            <!-- Modul 16 Latihan -->
            <div class="portal-card">
                <div class="card-top">
                    <span class="card-tag tag-amber">Pertemuan 16</span>
                    <div class="card-title">Testing, Debugging & Error 404</div>
                    <div class="card-desc">
                        Simulasi kalkulasi IPK dengan try-catch division by zero, logging laravel.log, debug dump (dd), serta custom error 404.
                    </div>
                    <div class="links-list">
                        <a href="{{ url('/uji-nilai') }}" class="link-item"><span>Panel Uji Nilai & Debugging</span> <code>/uji-nilai</code></a>
                        <a href="{{ url('/uji-nilai/hitung/2410114003') }}" class="link-item"><span>Uji Exception (SKS = 0)</span> <code>/uji-nilai/hitung/2410114003</code></a>
                        <a href="{{ url('/uji-nilai/hitung/99999999') }}" class="link-item"><span>Uji Custom Error 404</span> <code>/uji-nilai/hitung/99999999</code></a>
                    </div>
                </div>
                <div class="card-footer">
                    <span style="font-size: 12px; color: var(--text-muted);">PHPUnit: 4 Passed</span>
                    <a href="{{ url('/uji-nilai') }}" class="btn-open">Buka Uji Nilai &rarr;</a>
                </div>
            </div>

            <!-- Modul 17 Latihan -->
            <div class="portal-card">
                <div class="card-top">
                    <span class="card-tag tag-blue">Pertemuan 17</span>
                    <div class="card-title">Laporan Kas PDF, Excel &amp; Print</div>
                    <div class="card-desc">
                        Laporan keuangan kas HIMATIF dengan filter kategori, export PDF resmi (DomPDF), Excel CSV (UTF-8 BOM), dan cetak langsung.
                    </div>
                    <div class="links-list">
                        <a href="{{ url('/laporan') }}" class="link-item"><span>Laporan Kas Himpunan</span> <code>/laporan</code></a>
                        <a href="{{ url('/laporan/pdf?kategori=Semua&mode=stream') }}" target="_blank" class="link-item"><span>Preview PDF DomPDF</span> <code>/laporan/pdf</code></a>
                        <a href="{{ url('/laporan/excel?kategori=Semua') }}" class="link-item"><span>Download Excel (CSV)</span> <code>/laporan/excel</code></a>
                    </div>
                </div>
                <div class="card-footer">
                    <span style="font-size: 12px; color: var(--text-muted);">DomPDF &amp; CSV BOM</span>
                    <a href="{{ url('/laporan') }}" class="btn-open">Buka Laporan &rarr;</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
