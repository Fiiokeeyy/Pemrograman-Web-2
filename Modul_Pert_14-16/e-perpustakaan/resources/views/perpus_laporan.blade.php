<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Inventaris Pustaka - E-Perpustakaan</title>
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
            --success-text: #15803d;
            --success-bg: #f0fdf4;
            --success-border: #bbf7d0;
            --warning-text: #b45309;
            --warning-bg: #fffbeb;
            --warning-border: #fde68a;
            --danger-text: #b91c1c;
            --danger-bg: #fef2f2;
            --danger-border: #fecaca;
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
            max-width: 1140px;
            margin: 0 auto;
            height: 64px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .brand-link {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: var(--text-main);
            font-weight: 700;
            font-size: 15px;
        }

        .brand-icon {
            width: 32px;
            height: 32px;
            background-color: var(--primary);
            color: #ffffff;
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .btn-nav {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 13px;
            font-weight: 600;
            color: var(--text-secondary);
            text-decoration: none;
            padding: 7px 14px;
            border: 1px solid var(--border);
            border-radius: 6px;
            background-color: var(--bg-surface);
            transition: all 0.15s ease;
        }

        .btn-nav:hover {
            color: var(--text-main);
            background-color: #f1f5f9;
        }

        .container {
            max-width: 1140px;
            margin: 28px auto;
            padding: 0 20px;
        }

        .page-header {
            margin-bottom: 20px;
        }

        .page-header h1 {
            font-size: 22px;
            font-weight: 800;
            color: var(--text-main);
            letter-spacing: -0.02em;
        }

        .page-header p {
            font-size: 14px;
            color: var(--text-secondary);
            margin-top: 2px;
        }

        .print-header {
            display: none;
            text-align: center;
            border-bottom: 2px solid #0f172a;
            padding-bottom: 12px;
            margin-bottom: 20px;
        }

        .print-header h2 {
            font-size: 18px;
            font-weight: 800;
            text-transform: uppercase;
        }

        .print-header p {
            font-size: 12px;
            color: #475569;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            margin-bottom: 20px;
        }

        .stat-card {
            background-color: var(--bg-surface);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 16px 20px;
        }

        .stat-label {
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--text-muted);
            margin-bottom: 4px;
        }

        .stat-val {
            font-size: 22px;
            font-weight: 800;
            color: var(--text-main);
        }

        .toolbar {
            background-color: var(--bg-surface);
            border: 1px solid var(--border);
            border-radius: 8px 8px 0 0;
            padding: 16px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 14px;
        }

        .filter-form {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .filter-form label {
            font-size: 13px;
            font-weight: 600;
            color: var(--text-secondary);
        }

        .filter-select {
            padding: 8px 12px;
            font-family: inherit;
            font-size: 13px;
            border: 1px solid var(--border);
            border-radius: 6px;
            background-color: var(--bg-page);
            color: var(--text-main);
            outline: none;
        }

        .export-actions {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 14px;
            border-radius: 6px;
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            border: 1px solid transparent;
            transition: all 0.15s ease;
            white-space: nowrap;
        }

        .btn-filter {
            background-color: #0f172a;
            color: #ffffff;
        }

        .btn-filter:hover {
            background-color: #1e293b;
        }

        .btn-preview {
            background-color: #fff7ed;
            color: #c2410c;
            border-color: #fed7aa;
        }

        .btn-preview:hover {
            background-color: #ffedd5;
        }

        .btn-pdf {
            background-color: #fef2f2;
            color: #b91c1c;
            border-color: #fecaca;
        }

        .btn-pdf:hover {
            background-color: #fee2e2;
        }

        .btn-excel {
            background-color: #f0fdf4;
            color: #15803d;
            border-color: #bbf7d0;
        }

        .btn-excel:hover {
            background-color: #dcfce7;
        }

        .btn-print {
            background-color: var(--primary);
            color: #ffffff;
        }

        .btn-print:hover {
            background-color: var(--primary-hover);
        }

        .table-wrapper {
            background-color: var(--bg-surface);
            border: 1px solid var(--border);
            border-top: none;
            border-radius: 0 0 8px 8px;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
            text-align: left;
        }

        thead {
            background-color: #f8fafc;
        }

        th {
            padding: 12px 18px;
            font-weight: 600;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--text-secondary);
            border-bottom: 1px solid var(--border);
            white-space: nowrap;
        }

        td {
            padding: 13px 18px;
            border-bottom: 1px solid var(--border);
            color: var(--text-main);
            vertical-align: middle;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        .code-pill {
            font-family: monospace;
            font-size: 12px;
            font-weight: 700;
            background-color: #f1f5f9;
            border: 1px solid #cbd5e1;
            padding: 3px 8px;
            border-radius: 4px;
            white-space: nowrap;
        }

        .status-badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
        }

        .badge-ready {
            background-color: var(--success-bg);
            color: var(--success-text);
            border: 1px solid var(--success-border);
        }

        .badge-low {
            background-color: var(--warning-bg);
            color: var(--warning-text);
            border: 1px solid var(--warning-border);
        }

        .badge-empty {
            background-color: var(--danger-bg);
            color: var(--danger-text);
            border: 1px solid var(--danger-border);
        }

        .summary-footer {
            background-color: #f8fafc;
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 16px 20px;
            margin-top: 16px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            font-size: 13px;
            color: var(--text-secondary);
        }

        @media print {
            .no-print {
                display: none !important;
            }
            .print-header {
                display: block;
            }
            body {
                background: #ffffff;
                padding: 0;
            }
            .container {
                max-width: 100%;
                margin: 0;
                padding: 0;
            }
            .table-wrapper, .stat-card, .summary-footer {
                border-color: #94a3b8;
            }
        }

        @media (max-width: 820px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <header class="navbar no-print">
        <div class="navbar-inner">
            <a href="{{ url('/perpus/dashboard') }}" class="brand-link">
                <div class="brand-icon">&#128218;</div>
                <span>E-Perpustakaan</span>
            </a>
            <div class="nav-actions">
                <a href="{{ url('/perpus/katalog-api') }}" class="btn-nav">Katalog Buku</a>
                <a href="{{ url('/perpus/dashboard') }}" class="btn-nav">&larr; Dashboard</a>
            </div>
        </div>
    </header>

    <main class="container">
        <div class="print-header">
            <h2>Perpustakaan Universitas — Laporan Inventaris Koleksi Buku</h2>
            <p>Filter Status: {{ $status_aktif }} &middot; Dicetak pada: {{ date('d F Y') }}</p>
        </div>

        <div class="page-header no-print">
            <h1>Laporan &amp; Export Koleksi Pustaka</h1>
            <p>Rekapitulasi inventaris buku perpustakaan dengan fitur filter status, cetak langsung, PDF, dan Excel (CSV).</p>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-label">Total Judul (Sesuai Filter)</div>
                <div class="stat-val">{{ $rekap['total_judul'] }} <span style="font-size: 13px; font-weight: 500; color: var(--text-muted);">Judul</span></div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Total Eksemplar Fisik</div>
                <div class="stat-val">{{ $rekap['total_stok'] }} <span style="font-size: 13px; font-weight: 500; color: var(--text-muted);">Eksemplar</span></div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Filter Aktif Saat Ini</div>
                <div class="stat-val" style="font-size: 18px; color: var(--primary); margin-top: 2px;">{{ $status_aktif }}</div>
            </div>
        </div>

        <div class="toolbar no-print">
            <form method="GET" action="{{ url('/perpus/laporan') }}" class="filter-form">
                <label for="statusSelect">Filter Status Stok:</label>
                <select name="status" id="statusSelect" class="filter-select">
                    <option value="Semua" {{ $status_aktif === 'Semua' ? 'selected' : '' }}>Semua Koleksi</option>
                    <option value="Tersedia" {{ $status_aktif === 'Tersedia' ? 'selected' : '' }}>Stok Tersedia (&gt; 0)</option>
                    <option value="Menipis" {{ $status_aktif === 'Menipis' ? 'selected' : '' }}>Stok Menipis (1 - 5)</option>
                    <option value="Habis" {{ $status_aktif === 'Habis' ? 'selected' : '' }}>Stok Habis (0)</option>
                </select>
                <button type="submit" class="btn btn-filter">Terapkan Filter</button>
            </form>

            <div class="export-actions">
                <a href="{{ url('/perpus/laporan/pdf?status=' . $status_aktif . '&mode=stream') }}" target="_blank" class="btn btn-preview">
                    Preview PDF
                </a>
                <a href="{{ url('/perpus/laporan/pdf?status=' . $status_aktif . '&mode=download') }}" class="btn btn-pdf">
                    Download PDF
                </a>
                <a href="{{ url('/perpus/laporan/excel?status=' . $status_aktif) }}" class="btn btn-excel">
                    Export Excel (CSV)
                </a>
                <button type="button" onclick="window.print()" class="btn btn-print">
                    Cetak Langsung
                </button>
            </div>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th style="width: 60px; text-align: center;">No</th>
                        <th style="width: 120px;">Kode Buku</th>
                        <th>Judul Buku</th>
                        <th style="width: 220px;">Penulis</th>
                        <th style="width: 110px; text-align: center;">Stok</th>
                        <th style="width: 150px; text-align: center;">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($daftar_buku as $buku)
                        <tr>
                            <td style="text-align: center; color: var(--text-muted); font-weight: 600;">{{ $loop->iteration }}</td>
                            <td><span class="code-pill">{{ $buku->kode_buku }}</span></td>
                            <td><strong>{{ $buku->judul_buku }}</strong></td>
                            <td style="color: var(--text-secondary);">{{ $buku->penulis }}</td>
                            <td style="text-align: center; font-weight: 700;">{{ $buku->stok }}</td>
                            <td style="text-align: center;">
                                @if ($buku->stok > 5)
                                    <span class="status-badge badge-ready">Tersedia</span>
                                @elseif ($buku->stok > 0)
                                    <span class="status-badge badge-low">Stok Menipis</span>
                                @else
                                    <span class="status-badge badge-empty">Stok Habis</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 32px; color: var(--text-muted);">
                                Tidak ada data buku untuk filter status <strong>{{ $status_aktif }}</strong>.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="summary-footer">
            <span>Menampilkan <strong>{{ $rekap['total_judul'] }} judul</strong> dengan akumulasi <strong>{{ $rekap['total_stok'] }} eksemplar</strong> buku fisik.</span>
            <span>Sumber Data: Basis Data MySQL <code>db_eperpustakaan</code></span>
        </div>
    </main>
</body>
</html>
