<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peminjaman Mandiri - Khusus Anggota</title>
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
            --primary: #15803d;
            --accent: #16a34a;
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

        .container {
            max-width: 760px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .card {
            background-color: var(--bg-surface);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 32px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
            border-left: 5px solid var(--accent);
        }

        .badge-role {
            display: inline-block;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            background-color: #dcfce7;
            color: #15803d;
            padding: 3px 8px;
            border-radius: 4px;
            margin-bottom: 8px;
        }

        h2 {
            font-size: 20px;
            font-weight: 700;
            color: var(--text-main);
            margin-bottom: 8px;
        }

        p {
            font-size: 14px;
            color: var(--text-secondary);
            margin-bottom: 20px;
        }

        .actions {
            display: flex;
            gap: 12px;
        }

        .btn {
            display: inline-block;
            padding: 8px 16px;
            font-size: 13px;
            font-weight: 600;
            border-radius: 6px;
            text-decoration: none;
            transition: background-color 0.15s ease;
        }

        .btn-primary {
            background-color: var(--primary);
            color: white;
        }

        .btn-outline {
            background-color: transparent;
            border: 1px solid var(--border);
            color: var(--text-main);
        }

        .btn-outline:hover {
            background-color: #f1f5f9;
        }
    </style>
</head>
<body>
    @include('partials.tugas_nav', ['tugasAktif' => 'perpus-auth'])

    <div class="container">
        <div class="card">
            <span class="badge-role">Otorisasi Middleware: Role Anggota</span>
            <h2>Formulir Peminjaman Koleksi Pustaka Mandiri</h2>
            <p>
                Halo Anggota Mahasiswa! Anda memiliki izin meminjam buku hingga durasi 14 hari kerja. Pastikan buku dikembalikan tepat waktu agar terhindar dari denda keterlambatan sistem sebesar Rp 2.000 per hari.
            </p>
            <div class="actions">
                <a href="{{ url('/perpus/katalog-api') }}" class="btn btn-primary">Cari Buku di Katalog API &rarr;</a>
                <a href="{{ url('/perpus/dashboard') }}" class="btn btn-outline">&larr; Kembali ke Dashboard</a>
            </div>
        </div>
    </div>
</body>
</html>
