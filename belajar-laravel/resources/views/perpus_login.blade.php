<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Portal E-Perpustakaan Kampus</title>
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
            --danger-bg: #fee2e2;
            --danger-text: #991b1b;
            --success-bg: #dcfce7;
            --success-text: #15803d;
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

        .auth-wrapper {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px 20px;
        }

        .auth-card {
            background-color: var(--bg-surface);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 32px 36px;
            max-width: 440px;
            width: 100%;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }

        .auth-header {
            margin-bottom: 24px;
        }

        .auth-badge {
            display: inline-block;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--primary);
            background-color: #eff6ff;
            padding: 3px 8px;
            border-radius: 4px;
            margin-bottom: 8px;
        }

        h2 {
            font-size: 20px;
            font-weight: 700;
            color: var(--text-main);
            letter-spacing: -0.02em;
            margin-bottom: 4px;
        }

        .subtitle {
            font-size: 13px;
            color: var(--text-secondary);
        }

        .alert-box {
            padding: 10px 14px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 500;
            margin-bottom: 18px;
        }

        .alert-danger {
            background-color: var(--danger-bg);
            color: var(--danger-text);
            border: 1px solid #fecaca;
        }

        .alert-success {
            background-color: var(--success-bg);
            color: var(--success-text);
            border: 1px solid #bbf7d0;
        }

        .form-group {
            margin-bottom: 16px;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: var(--text-main);
            margin-bottom: 6px;
        }

        input {
            width: 100%;
            padding: 9px 12px;
            font-family: inherit;
            font-size: 13px;
            border: 1px solid var(--border);
            border-radius: 6px;
            outline: none;
            transition: border-color 0.15s ease;
        }

        input:focus {
            border-color: var(--accent);
        }

        .btn-submit {
            width: 100%;
            padding: 10px;
            font-family: inherit;
            font-size: 14px;
            font-weight: 600;
            color: #ffffff;
            background-color: var(--primary);
            border: none;
            border-radius: 6px;
            cursor: pointer;
            margin-top: 10px;
            transition: background-color 0.15s ease;
        }

        .btn-submit:hover {
            background-color: var(--primary-hover);
        }

        .demo-box {
            background-color: #f8fafc;
            border: 1px dashed var(--border);
            border-radius: 6px;
            padding: 14px;
            margin-top: 24px;
        }

        .demo-title {
            font-size: 12px;
            font-weight: 700;
            color: var(--text-secondary);
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .demo-pills {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .demo-pill {
            background-color: #ffffff;
            border: 1px solid var(--border);
            padding: 6px 10px;
            border-radius: 4px;
            font-size: 12px;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: border-color 0.15s ease;
        }

        .demo-pill:hover {
            border-color: var(--accent);
            background-color: #eff6ff;
        }

        .footer-link {
            text-align: center;
            margin-top: 20px;
            font-size: 13px;
            color: var(--text-secondary);
        }

        .footer-link a {
            color: var(--accent);
            font-weight: 600;
            text-decoration: none;
        }

        .footer-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    @include('partials.tugas_nav', ['tugasAktif' => 'perpus-auth'])

    <div class="auth-wrapper">
        <div class="auth-card">
            <div class="auth-header">
                <span class="auth-badge">Otorisasi Berbasis Role</span>
                <h2>Masuk E-Perpustakaan</h2>
                <p class="subtitle">Silakan login untuk mengakses layanan peminjaman atau kurasi katalog buku.</p>
            </div>

            @if (session('sukses'))
                <div class="alert-box alert-success">{{ session('sukses') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert-box alert-danger">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ url('/perpus/login') }}">
                @csrf
                <div class="form-group">
                    <label>Alamat Email</label>
                    <input type="email" id="emailInput" name="email" value="{{ old('email') }}" placeholder="nama@kampus.ac.id" required>
                </div>

                <div class="form-group">
                    <label>Kata Sandi (Password)</label>
                    <input type="password" id="passwordInput" name="password" placeholder="Masukkan password" required>
                </div>

                <button type="submit" class="btn-submit">Masuk ke Sistem &rarr;</button>
            </form>

            <div class="demo-box">
                <div class="demo-title">Akun Pengujian (Klik untuk Otomatis Isi):</div>
                <div class="demo-pills">
                    <div class="demo-pill" onclick="isiAkun('admin@perpus.ac.id', 'password123')">
                        <span><strong>Pustakawan:</strong> admin@perpus.ac.id</span>
                        <span style="color: var(--primary); font-weight: 600;">Pakai &raquo;</span>
                    </div>
                    <div class="demo-pill" onclick="isiAkun('aufa@mahasiswa.ac.id', 'password123')">
                        <span><strong>Anggota:</strong> aufa@mahasiswa.ac.id</span>
                        <span style="color: var(--primary); font-weight: 600;">Pakai &raquo;</span>
                    </div>
                </div>
            </div>

            <div class="footer-link">
                Belum terdaftar? <a href="{{ url('/perpus/register') }}">Buat Akun Anggota Baru</a>
            </div>
        </div>
    </div>

    <script>
        function isiAkun(email, pass) {
            document.getElementById('emailInput').value = email;
            document.getElementById('passwordInput').value = pass;
        }
    </script>
</body>
</html>
