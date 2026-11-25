<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard E-Perpustakaan - Universitas</title>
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
            --pustakawan: #0284c7;
            --pustakawan-bg: #e0f2fe;
            --anggota: #16a34a;
            --anggota-bg: #dcfce7;
            --qa-color: #6366f1;
            --qa-bg: #eef2ff;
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
            line-height: 1.6;
        }

        .navbar {
            background-color: var(--bg-surface);
            border-bottom: 1px solid var(--border);
            padding: 0 24px;
        }

        .navbar-inner {
            max-width: 1080px;
            margin: 0 auto;
            height: 64px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .brand-group {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: var(--text-main);
        }

        .brand-logo {
            width: 36px;
            height: 36px;
            background-color: var(--primary);
            color: #ffffff;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 16px;
        }

        .brand-text h1 {
            font-size: 15px;
            font-weight: 700;
            letter-spacing: -0.01em;
            color: var(--text-main);
            line-height: 1.2;
        }

        .brand-text p {
            font-size: 12px;
            color: var(--text-muted);
            line-height: 1.2;
        }

        .user-nav {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .btn-logout-nav {
            background: none;
            border: 1px solid var(--border);
            color: var(--text-secondary);
            padding: 6px 14px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .btn-logout-nav:hover {
            background-color: #f1f5f9;
            color: #b91c1c;
            border-color: #fca5a5;
        }

        .container {
            max-width: 1080px;
            margin: 32px auto;
            padding: 0 20px;
        }

        .hero-banner {
            background: #ffffff;
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 26px 30px;
            margin-bottom: 24px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.03);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 18px;
        }

        .hero-title {
            font-size: 22px;
            font-weight: 700;
            color: var(--text-main);
            letter-spacing: -0.02em;
            margin-bottom: 4px;
        }

        .hero-subtitle {
            font-size: 14px;
            color: var(--text-secondary);
        }

        .role-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.02em;
            text-transform: uppercase;
        }

        .role-pill.pustakawan {
            background-color: var(--pustakawan-bg);
            color: var(--pustakawan);
            border: 1px solid #bae6fd;
        }

        .role-pill.anggota {
            background-color: var(--anggota-bg);
            color: var(--anggota);
            border: 1px solid #bbf7d0;
        }

        .section-label {
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--text-muted);
            margin-bottom: 14px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 20px;
            margin-bottom: 24px;
        }

        .portal-card {
            background: #ffffff;
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 22px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
            transition: border-color 0.15s ease;
        }

        .portal-card:hover {
            border-color: var(--border-hover);
        }

        .card-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 14px;
        }

        .card-header-icon {
            width: 42px;
            height: 42px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        .icon-blue {
            background-color: #eff6ff;
            color: #1e40af;
        }

        .icon-green {
            background-color: #f0fdf4;
            color: #15803d;
        }

        .icon-amber {
            background-color: #fffbeb;
            color: #b45309;
        }

        .icon-indigo {
            background-color: #eef2ff;
            color: #4338ca;
        }

        .card-tag {
            font-size: 11px;
            font-weight: 700;
            padding: 3px 8px;
            border-radius: 4px;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }

        .tag-pustakawan {
            background-color: #e0f2fe;
            color: #0369a1;
        }

        .tag-anggota {
            background-color: #dcfce7;
            color: #15803d;
        }

        .tag-all {
            background-color: #f1f5f9;
            color: var(--text-secondary);
        }

        .tag-qa {
            background-color: #ede9fe;
            color: #6d28d9;
        }

        .portal-card h3 {
            font-size: 16px;
            font-weight: 700;
            color: var(--text-main);
            margin-bottom: 6px;
        }

        .portal-card p {
            font-size: 13px;
            color: var(--text-secondary);
            line-height: 1.5;
            margin-bottom: 18px;
        }

        .btn-card-action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 9px 16px;
            font-size: 13px;
            font-weight: 600;
            border-radius: 6px;
            text-decoration: none;
            transition: all 0.15s ease;
            width: 100%;
        }

        .btn-primary {
            background-color: var(--primary);
            color: #ffffff;
        }

        .btn-primary:hover {
            background-color: var(--primary-hover);
        }

        .btn-outline {
            background-color: transparent;
            border: 1px solid var(--border);
            color: var(--text-main);
        }

        .btn-outline:hover {
            background-color: #f1f5f9;
            border-color: var(--border-hover);
        }

        .btn-amber {
            background-color: #f59e0b;
            color: #ffffff;
        }

        .btn-amber:hover {
            background-color: #d97706;
        }

        .btn-green {
            background-color: #16a34a;
            color: #ffffff;
        }

        .btn-green:hover {
            background-color: #15803d;
        }

        .btn-indigo {
            background-color: #6366f1;
            color: #ffffff;
        }

        .btn-indigo:hover {
            background-color: #4f46e5;
        }

        .info-card {
            background-color: #ffffff;
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 20px 24px;
            display: flex;
            align-items: flex-start;
            gap: 16px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
        }

        .info-icon {
            font-size: 20px;
            line-height: 1;
            margin-top: 2px;
        }

        .info-content h4 {
            font-size: 14px;
            font-weight: 700;
            color: var(--text-main);
            margin-bottom: 4px;
        }

        .info-content p {
            font-size: 13px;
            color: var(--text-secondary);
            line-height: 1.5;
        }

        @media (max-width: 640px) {
            .hero-banner {
                padding: 20px;
            }
            .cards-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <header class="navbar">
        <div class="navbar-inner">
            <a href="{{ url('/perpus/dashboard') }}" class="brand-group">
                <div class="brand-logo">&#128218;</div>
                <div class="brand-text">
                    <h1>E-Perpustakaan</h1>
                    <p>Sistem Informasi Pustaka Kampus</p>
                </div>
            </a>
            <div class="user-nav">
                <form method="POST" action="{{ url('/perpus/logout') }}" style="margin: 0;">
                    @csrf
                    <button type="submit" class="btn-logout-nav">Keluar</button>
                </form>
            </div>
        </div>
    </header>

    <main class="container">
        <div class="hero-banner">
            <div>
                <h2 class="hero-title">Halo, {{ Auth::user()->name }}</h2>
                <p class="hero-subtitle">Email Akun: <strong>{{ Auth::user()->email }}</strong></p>
            </div>
            <div>
                @if (Auth::user()->role === 'pustakawan')
                    <span class="role-pill pustakawan">&#9881; Pustakawan (Administrator)</span>
                @else
                    <span class="role-pill anggota">&#10003; Anggota Perpustakaan</span>
                @endif
            </div>
        </div>

        <div class="section-label">
            <span>Menu Layanan & Pengujian Otorisasi Role (Modul 14 – 16)</span>
            <span style="font-size: 11px; font-weight: 600; text-transform: none; color: var(--text-muted);">Role Login Saat Ini: <strong>{{ ucfirst(Auth::user()->role) }}</strong></span>
        </div>

        <div class="cards-grid">
            <!-- KARTU 1: KATALOG BUKU SPA (MODUL 15 & 16) -->
            <div class="portal-card">
                <div>
                    <div class="card-top">
                        <div class="card-header-icon icon-blue">&#128214;</div>
                        <span class="card-tag tag-all">Semua Role</span>
                    </div>
                    <h3>Katalog Koleksi Pustaka</h3>
                    <p>Katalog buku interaktif dengan pencarian realtime, modal registrasi buku baru, modal peminjaman (uji durasi > 14 hari), dan hapus data.</p>
                </div>
                <a href="{{ url('/perpus/katalog-api') }}" class="btn-card-action btn-primary">
                    Buka Katalog Buku &rarr;
                </a>
            </div>

            <!-- KARTU 2: KELOLA BUKU PUSTAKAWAN (MODUL 14) -->
            <div class="portal-card">
                <div>
                    <div class="card-top">
                        <div class="card-header-icon icon-amber">&#9881;</div>
                        <span class="card-tag tag-pustakawan">Khusus Pustakawan</span>
                    </div>
                    <h3>Manajemen & Kurasi Buku</h3>
                    <p>Panel kurasi stok rak dan inventarisasi khusus Pustakawan. Dilindungi oleh middleware <code>role:pustakawan</code>.</p>
                </div>
                <a href="{{ url('/perpus/kelola-buku') }}" class="btn-card-action btn-amber">
                    Buka Kelola Buku &rarr;
                </a>
            </div>

            <!-- KARTU 3: PEMINJAMAN MANDIRI ANGGOTA (MODUL 14) -->
            <div class="portal-card">
                <div>
                    <div class="card-top">
                        <div class="card-header-icon icon-green">&#128221;</div>
                        <span class="card-tag tag-anggota">Khusus Anggota</span>
                    </div>
                    <h3>Formulir Peminjaman Mandiri</h3>
                    <p>Layanan peminjaman buku mandiri untuk mahasiswa. Dilindungi oleh middleware <code>role:anggota</code>.</p>
                </div>
                <a href="{{ url('/perpus/pinjam-buku') }}" class="btn-card-action btn-green">
                    Buka Formulir Pinjam &rarr;
                </a>
            </div>

            <!-- KARTU 4: PENGUJIAN QA & ERROR HANDLING (MODUL 16) -->
            <div class="portal-card">
                <div>
                    <div class="card-top">
                        <div class="card-header-icon icon-indigo">&#128030;</div>
                        <span class="card-tag tag-qa">Testing & QA</span>
                    </div>
                    <h3>Uji Robust Error Handling (404)</h3>
                    <p>Pengujian penanganan galat HTTP 404 Custom Error View pada rute yang tidak terdaftar agar tidak crash atau bocor debug info.</p>
                </div>
                <a href="{{ url('/perpus/halaman-ngawur-tes-404') }}" target="_blank" class="btn-card-action btn-indigo">
                    Uji Custom 404 View &rarr;
                </a>
            </div>
        </div>

        <div class="info-card">
            <div class="info-icon">&#8505;</div>
            <div class="info-content">
                <h4>Informasi Pengujian Otorisasi & Resiliensi Sistem:</h4>
                <p>
                    Jika akun Anda adalah <strong>Anggota</strong>, mencoba mengklik <em>Manajemen & Kurasi Buku</em> akan ditolak dengan status HTTP 403 (Forbidden) oleh Middleware Laravel. Begitu pula sebaliknya jika login sebagai <strong>Pustakawan</strong>. Untuk menguji Exception Handling peminjaman > 14 hari, gunakan tombol <em>Pinjam</em> pada halaman <em>Katalog Buku</em>.
                </p>
            </div>
        </div>
    </main>
</body>
</html>
