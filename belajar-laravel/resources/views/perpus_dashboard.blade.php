<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard E-Perpustakaan Kampus</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-page: #f8fafc;
            --bg-surface: #ffffff;
            --border: #e2e8f0;
            --text-main: #0f172a;
            --text-secondary: #475569;
            --text-muted: #64748b;
            --primary: #1e3a8a;
            --primary-hover: #1e40af;
            --accent: #2563eb;
            --pustakawan: #0369a1;
            --anggota: #15803d;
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
            max-width: 860px;
            margin: 36px auto;
            padding: 0 20px;
        }

        .dashboard-card {
            background-color: var(--bg-surface);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 32px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
            margin-bottom: 24px;
        }

        .profile-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid var(--border);
            padding-bottom: 20px;
            margin-bottom: 24px;
            flex-wrap: wrap;
            gap: 16px;
        }

        .user-name {
            font-size: 22px;
            font-weight: 700;
            letter-spacing: -0.02em;
            color: var(--text-main);
        }

        .user-email {
            font-size: 13px;
            color: var(--text-secondary);
            margin-top: 2px;
        }

        .badge-role {
            font-size: 12px;
            font-weight: 700;
            padding: 4px 12px;
            border-radius: 4px;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }

        .badge-pustakawan {
            background-color: #e0f2fe;
            color: #0369a1;
            border: 1px solid #bae6fd;
        }

        .badge-anggota {
            background-color: #dcfce7;
            color: #15803d;
            border: 1px solid #bbf7d0;
        }

        .menu-title {
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--text-muted);
            margin-bottom: 14px;
        }

        .menu-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            margin-bottom: 20px;
        }

        .menu-card {
            background-color: #f8fafc;
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 20px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .menu-card h3 {
            font-size: 16px;
            font-weight: 700;
            color: var(--text-main);
            margin-bottom: 6px;
        }

        .menu-card p {
            font-size: 13px;
            color: var(--text-secondary);
            line-height: 1.5;
            margin-bottom: 16px;
        }

        .btn-menu {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 8px 14px;
            font-size: 13px;
            font-weight: 600;
            border-radius: 6px;
            text-decoration: none;
            color: #ffffff;
            transition: background-color 0.15s ease;
        }

        .btn-pustakawan {
            background-color: #0284c7;
        }

        .btn-pustakawan:hover {
            background-color: #0369a1;
        }

        .btn-anggota {
            background-color: #16a34a;
        }

        .btn-anggota:hover {
            background-color: #15803d;
        }

        .api-banner {
            background-color: #f1f5f9;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            padding: 18px 22px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 10px;
        }

        .api-banner-text h4 {
            font-size: 14px;
            font-weight: 700;
            color: var(--text-main);
            margin-bottom: 2px;
        }

        .api-banner-text p {
            font-size: 13px;
            color: var(--text-secondary);
        }

        .btn-api {
            padding: 8px 16px;
            font-size: 13px;
            font-weight: 600;
            color: #ffffff;
            background-color: var(--primary);
            border-radius: 6px;
            text-decoration: none;
            transition: background-color 0.15s ease;
        }

        .btn-api:hover {
            background-color: var(--primary-hover);
        }

        .btn-logout {
            width: 100%;
            padding: 10px;
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            color: #dc2626;
            background-color: #fff1f2;
            border: 1px solid #fecdd3;
            border-radius: 6px;
            cursor: pointer;
            margin-top: 24px;
            transition: all 0.15s ease;
        }

        .btn-logout:hover {
            background-color: #ffe4e6;
            border-color: #fda4af;
        }

        @media (max-width: 640px) {
            .menu-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    @include('partials.tugas_nav', ['tugasAktif' => 'perpus-auth'])

    <div class="container">
        <div class="dashboard-card">
            <div class="profile-row">
                <div>
                    <div class="user-name">Halo, {{ Auth::user()->name }}</div>
                    <div class="user-email">Email Terdaftar: <strong>{{ Auth::user()->email }}</strong></div>
                </div>
                <div>
                    @if (Auth::user()->role === 'pustakawan')
                        <span class="badge-role badge-pustakawan">Pustakawan (Admin)</span>
                    @else
                        <span class="badge-role badge-anggota">Anggota Perpustakaan</span>
                    @endif
                </div>
            </div>

            <div class="menu-title">Menu Otorisasi Sesuai Hak Akses:</div>

            <div class="menu-grid">
                <div class="menu-card">
                    <div>
                        <h3>Kelola Koleksi Buku</h3>
                        <p>Akses fitur kurasi pustaka, pembaruan stok fisik buku, dan master katalog (Khusus Pustakawan).</p>
                    </div>
                    <a href="{{ url('/perpus/kelola-buku') }}" class="btn-menu btn-pustakawan">
                        Buka Halaman Kelola Buku &rarr;
                    </a>
                </div>

                <div class="menu-card">
                    <div>
                        <h3>Peminjaman Mandiri</h3>
                        <p>Pencarian koleksi pustaka aktif, simulasi peminjaman, dan cek masa pinjam (Khusus Anggota).</p>
                    </div>
                    <a href="{{ url('/perpus/pinjam-buku') }}" class="btn-menu btn-anggota">
                        Buka Formulir Pinjam Buku &rarr;
                    </a>
                </div>
            </div>

            <div class="api-banner">
                <div class="api-banner-text">
                    <h4>Katalog Interaktif (Single Page App & RESTful API)</h4>
                    <p>Integrasi fetch API endpoint <code>/api/buku</code> dengan filter live-search dan CRUD instan.</p>
                </div>
                <a href="{{ url('/perpus/katalog-api') }}" class="btn-api">Buka Katalog API &rarr;</a>
            </div>

            <form method="POST" action="{{ url('/perpus/logout') }}">
                @csrf
                <button type="submit" class="btn-logout">Keluar (Logout dari Akun)</button>
            </form>
        </div>
    </div>
</body>
</html>
