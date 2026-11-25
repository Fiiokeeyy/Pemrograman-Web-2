<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail {{ $lab['nama_lab'] }} - Inventaris Lab</title>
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
            --accent: #2563eb;
            --success-text: #15803d;
            --success-bg: #f0fdf4;
            --success-border: #bbf7d0;
            --warning-text: #b45309;
            --warning-bg: #fffbeb;
            --warning-border: #fde68a;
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
            max-width: 820px;
            margin: 36px auto;
            padding: 0 20px;
        }

        .detail-card {
            background-color: var(--bg-surface);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 32px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
        }

        .header-section {
            border-bottom: 1px solid var(--border);
            padding-bottom: 20px;
            margin-bottom: 24px;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            flex-wrap: wrap;
            gap: 12px;
        }

        .kode-tag {
            font-family: monospace;
            font-size: 13px;
            font-weight: 700;
            background-color: #f1f5f9;
            color: var(--primary);
            padding: 4px 10px;
            border-radius: 4px;
            border: 1px solid #cbd5e1;
            display: inline-block;
            margin-bottom: 8px;
        }

        h1 {
            font-size: 22px;
            font-weight: 700;
            color: var(--text-main);
            letter-spacing: -0.02em;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 12px;
            border-radius: 4px;
            font-size: 13px;
            font-weight: 600;
        }

        .status-tersedia {
            background-color: var(--success-bg);
            color: var(--success-text);
            border: 1px solid var(--success-border);
        }

        .status-maintenance {
            background-color: var(--warning-bg);
            color: var(--warning-text);
            border: 1px solid var(--warning-border);
        }

        .spec-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            margin-bottom: 24px;
        }

        .spec-box {
            background-color: #f8fafc;
            border: 1px solid var(--border);
            border-radius: 6px;
            padding: 16px;
        }

        .spec-label {
            font-size: 12px;
            font-weight: 600;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 4px;
        }

        .spec-value {
            font-size: 16px;
            font-weight: 700;
            color: var(--text-main);
        }

        .facilities-section {
            background-color: #f8fafc;
            border: 1px solid var(--border);
            border-radius: 6px;
            padding: 20px;
            margin-bottom: 28px;
        }

        .facilities-title {
            font-size: 14px;
            font-weight: 700;
            color: var(--text-main);
            margin-bottom: 8px;
        }

        .facilities-content {
            font-size: 14px;
            color: var(--text-secondary);
            line-height: 1.7;
        }

        .actions-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-top: 1px solid var(--border);
            padding-top: 20px;
        }

        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 9px 18px;
            font-size: 13px;
            font-weight: 600;
            color: #ffffff;
            background-color: var(--primary);
            border-radius: 6px;
            text-decoration: none;
            transition: background-color 0.15s ease;
        }

        .btn-back:hover {
            background-color: #1e40af;
        }
    </style>
</head>
<body>
    @include('partials.tugas_nav', ['tugasAktif' => 'lab'])

    <div class="container">
        <div class="detail-card">
            <div class="header-section">
                <div>
                    <span class="kode-tag">{{ $lab['kode_lab'] }}</span>
                    <h1>{{ $lab['nama_lab'] }}</h1>
                </div>
                <div>
                    @if(strtolower($lab['status']) == 'tersedia')
                        <span class="status-badge status-tersedia">Tersedia untuk Praktikum</span>
                    @else
                        <span class="status-badge status-maintenance">Sedang Dalam Pemeliharaan</span>
                    @endif
                </div>
            </div>

            <div class="spec-grid">
                <div class="spec-box">
                    <div class="spec-label">Dosen Penanggung Jawab</div>
                    <div class="spec-value">{{ $lab['penanggung_jawab'] }}</div>
                </div>
                <div class="spec-box">
                    <div class="spec-label">Kapasitas Komputer</div>
                    <div class="spec-value">{{ $lab['kapasitas_pc'] }} Unit PC Workstation</div>
                </div>
            </div>

            <div class="facilities-section">
                <div class="facilities-title">Spesifikasi Fasilitas & Hardware:</div>
                <p class="facilities-content">{{ $lab['fasilitas'] }}</p>
            </div>

            <div class="actions-row">
                <a href="{{ url('/laboratorium') }}" class="btn-back">&larr; Kembali ke Daftar Lab</a>
                <span style="font-size: 13px; color: var(--text-muted);">Sistem Inventaris Jurusan Teknik Informatika</span>
            </div>
        </div>
    </div>
</body>
</html>
