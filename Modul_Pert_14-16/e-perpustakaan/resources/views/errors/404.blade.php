<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Halaman Tidak Ditemukan</title>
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
        }

        .error-wrapper {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 60px 20px;
        }

        .error-card {
            background-color: var(--bg-surface);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 40px;
            max-width: 500px;
            width: 100%;
            text-align: center;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }

        .badge-404 {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            background-color: #fee2e2;
            color: #991b1b;
            padding: 3px 8px;
            border-radius: 4px;
            display: inline-block;
            margin-bottom: 12px;
        }

        .error-code {
            font-size: 64px;
            font-weight: 800;
            color: var(--text-main);
            margin: 0 0 10px 0;
            line-height: 1;
            letter-spacing: -2px;
        }

        .error-title {
            font-size: 18px;
            font-weight: 700;
            margin: 0 0 8px 0;
        }

        .error-desc {
            font-size: 14px;
            color: var(--text-secondary);
            line-height: 1.6;
            margin-bottom: 24px;
        }

        .btn-group {
            display: flex;
            gap: 10px;
            justify-content: center;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            padding: 9px 18px;
            font-size: 13px;
            font-weight: 600;
            border-radius: 6px;
            text-decoration: none;
            transition: background-color 0.15s ease;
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
        }
    </style>
</head>
<body>
    <div class="error-wrapper">
        <div class="error-card">
            <span class="badge-404">HTTP Status 404 &middot; Halaman Pustaka Tidak Ditemukan</span>
            <h1 class="error-code">404</h1>
            <div class="error-title">Koleksi atau Halaman Tidak Ditemukan</div>
            <p class="error-desc">
                Mohon maaf, tautan atau alamat URL yang Anda tuju tidak terdaftar dalam sistem perpustakaan atau telah dipindahkan.
            </p>
            <div class="btn-group">
                <a href="{{ url('/perpus/login') }}" class="btn btn-primary">&larr; Halaman Login Perpustakaan</a>
                <a href="{{ url('/perpus/katalog-api') }}" class="btn btn-outline">Katalog E-Perpus</a>
            </div>
        </div>
    </div>
</body>
</html>
