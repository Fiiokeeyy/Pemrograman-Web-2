<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Perpustakaan Kampus - Dashboard &amp; Katalog</title>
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
            line-height: 1.5;
        }

        /* Top App Navbar */
        .navbar {
            background-color: var(--bg-surface);
            border-bottom: 1px solid var(--border);
            padding: 0 24px;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .navbar-inner {
            max-width: 1180px;
            margin: 0 auto;
            height: 64px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
        }

        .nav-left {
            display: flex;
            align-items: center;
            gap: 28px;
        }

        .brand-group {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: var(--text-main);
        }

        .brand-logo {
            width: 34px;
            height: 34px;
            background-color: var(--primary);
            color: #ffffff;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
        }

        .brand-text {
            font-size: 15px;
            font-weight: 800;
            letter-spacing: -0.02em;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .nav-link {
            padding: 7px 12px;
            font-size: 13px;
            font-weight: 600;
            color: var(--text-secondary);
            text-decoration: none;
            border-radius: 6px;
            transition: all 0.15s ease;
        }

        .nav-link:hover {
            background-color: #f1f5f9;
            color: var(--text-main);
        }

        .nav-link.active {
            background-color: #eff6ff;
            color: var(--primary);
        }

        .nav-right {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .user-chip {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 4px 10px 4px 12px;
            background-color: #f8fafc;
            border: 1px solid var(--border);
            border-radius: 20px;
            font-size: 12px;
        }

        .user-chip-name {
            font-weight: 700;
            color: var(--text-main);
        }

        .role-tag {
            padding: 2px 8px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .role-tag.pustakawan {
            background-color: #e0f2fe;
            color: #0369a1;
        }

        .role-tag.anggota {
            background-color: #dcfce7;
            color: #15803d;
        }

        .btn-logout-nav {
            background: none;
            border: 1px solid var(--border);
            color: var(--text-secondary);
            padding: 6px 12px;
            border-radius: 6px;
            font-family: inherit;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .btn-logout-nav:hover {
            background-color: #fef2f2;
            color: #b91c1c;
            border-color: #fecaca;
        }

        /* Main Content */
        .container {
            max-width: 1180px;
            margin: 24px auto;
            padding: 0 20px;
        }

        .page-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            flex-wrap: wrap;
            gap: 16px;
            margin-bottom: 20px;
        }

        .page-top h1 {
            font-size: 22px;
            font-weight: 800;
            letter-spacing: -0.02em;
            color: var(--text-main);
        }

        .page-top p {
            font-size: 13px;
            color: var(--text-secondary);
            margin-top: 2px;
        }

        .top-actions {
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

        .btn-primary {
            background-color: var(--primary);
            color: #ffffff;
        }

        .btn-primary:hover {
            background-color: var(--primary-hover);
        }

        .btn-outline {
            background-color: #ffffff;
            color: var(--text-secondary);
            border-color: var(--border);
        }

        .btn-outline:hover {
            background-color: #f1f5f9;
            color: var(--text-main);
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

        /* Compact Stats Strip */
        .stats-strip {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 14px;
            margin-bottom: 20px;
        }

        .stat-box {
            background-color: var(--bg-surface);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 14px 18px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .stat-label {
            font-size: 12px;
            font-weight: 600;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }

        .stat-val {
            font-size: 20px;
            font-weight: 800;
            color: var(--text-main);
        }

        .status-dot-active {
            display: inline-block;
            width: 8px;
            height: 8px;
            background-color: #16a34a;
            border-radius: 50%;
            margin-right: 6px;
        }

        /* Katalog Table Section */
        .toolbar {
            background-color: var(--bg-surface);
            border: 1px solid var(--border);
            border-radius: 8px 8px 0 0;
            padding: 14px 18px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        .filter-pills {
            display: flex;
            align-items: center;
            gap: 6px;
            flex-wrap: wrap;
        }

        .filter-pill {
            padding: 6px 12px;
            font-family: inherit;
            font-size: 12px;
            font-weight: 600;
            border-radius: 6px;
            border: 1px solid var(--border);
            background-color: var(--bg-page);
            color: var(--text-secondary);
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .filter-pill:hover {
            border-color: var(--border-hover);
            color: var(--text-main);
        }

        .filter-pill.active {
            background-color: var(--primary);
            color: #ffffff;
            border-color: var(--primary);
        }

        .search-input {
            width: 300px;
            padding: 7px 12px;
            font-family: inherit;
            font-size: 13px;
            border: 1px solid var(--border);
            border-radius: 6px;
            outline: none;
            background-color: var(--bg-page);
        }

        .search-input:focus {
            border-color: var(--accent);
            background-color: #ffffff;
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
            padding: 11px 16px;
            font-weight: 600;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: var(--text-secondary);
            border-bottom: 1px solid var(--border);
            white-space: nowrap;
        }

        td {
            padding: 13px 16px;
            border-bottom: 1px solid var(--border);
            vertical-align: middle;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        tbody tr:hover {
            background-color: #f8fafc;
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

        .stock-badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
        }

        .stock-badge.ready {
            background-color: var(--success-bg);
            color: var(--success-text);
            border: 1px solid var(--success-border);
        }

        .stock-badge.low {
            background-color: var(--warning-bg);
            color: var(--warning-text);
            border: 1px solid var(--warning-border);
        }

        .stock-badge.empty {
            background-color: var(--danger-bg);
            color: var(--danger-text);
            border: 1px solid var(--danger-border);
        }

        .action-btns {
            display: flex;
            align-items: center;
            gap: 6px;
            justify-content: center;
            white-space: nowrap;
        }

        .btn-action-small {
            padding: 5px 12px;
            font-family: inherit;
            font-size: 12px;
            font-weight: 600;
            border-radius: 4px;
            cursor: pointer;
            border: 1px solid transparent;
            transition: all 0.15s ease;
        }

        .btn-pinjam {
            background-color: #eff6ff;
            color: #1e40af;
            border-color: #bfdbfe;
        }

        .btn-pinjam:hover {
            background-color: #1e40af;
            color: #ffffff;
        }

        .btn-hapus {
            background-color: var(--danger-bg);
            color: var(--danger-text);
            border-color: var(--danger-border);
        }

        .btn-hapus:hover {
            background-color: #dc2626;
            color: #ffffff;
        }

        /* Flowing Bottom Bar: Role Authorization & QA (Modul 14 & 16) */
        .bottom-bar {
            margin-top: 20px;
            background-color: var(--bg-surface);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 16px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 14px;
        }

        .bottom-bar-info {
            font-size: 13px;
            color: var(--text-secondary);
        }

        .bottom-bar-info strong {
            color: var(--text-main);
        }

        .bottom-bar-links {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        /* Modals */
        .modal-backdrop {
            position: fixed;
            inset: 0;
            background-color: rgba(15, 23, 42, 0.55);
            backdrop-filter: blur(2px);
            z-index: 10000;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .modal-backdrop.show {
            display: flex;
        }

        .modal-card {
            background-color: #ffffff;
            border: 1px solid var(--border);
            border-radius: 12px;
            max-width: 520px;
            width: 100%;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.15);
            overflow: hidden;
        }

        .modal-card.modal-lg {
            max-width: 680px;
        }

        .modal-header {
            padding: 16px 22px;
            border-bottom: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .modal-header h3 {
            font-size: 16px;
            font-weight: 700;
        }

        .btn-close-modal {
            background: none;
            border: none;
            font-size: 22px;
            line-height: 1;
            color: var(--text-muted);
            cursor: pointer;
            padding: 4px;
        }

        .modal-body {
            padding: 20px 22px;
        }

        .modal-footer {
            padding: 14px 22px;
            border-top: 1px solid var(--border);
            background-color: #f8fafc;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }

        .book-preview-box {
            background-color: #f1f5f9;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            padding: 12px 14px;
            margin-bottom: 16px;
        }

        .book-preview-title {
            font-size: 14px;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .book-preview-meta {
            font-size: 12px;
            color: var(--text-secondary);
            display: flex;
            gap: 14px;
            flex-wrap: wrap;
        }

        .preset-buttons {
            display: flex;
            gap: 8px;
            margin-top: 8px;
            flex-wrap: wrap;
        }

        .btn-preset {
            padding: 6px 12px;
            font-family: inherit;
            font-size: 12px;
            font-weight: 600;
            border-radius: 6px;
            cursor: pointer;
            border: 1px solid var(--border);
            background-color: #ffffff;
            color: var(--text-secondary);
        }

        .btn-preset.active {
            background-color: #eff6ff;
            border-color: #bfdbfe;
            color: #1e40af;
        }

        .btn-preset.danger-test {
            background-color: #fff1f2;
            border-color: #fecdd3;
            color: #be123c;
        }

        .form-group-modal {
            margin-bottom: 14px;
        }

        .form-group-modal label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: var(--text-secondary);
            margin-bottom: 6px;
        }

        .form-group-modal input {
            width: 100%;
            padding: 9px 12px;
            font-family: inherit;
            font-size: 13px;
            border: 1px solid var(--border);
            border-radius: 6px;
            outline: none;
        }

        .form-group-modal input:focus {
            border-color: var(--accent);
        }

        .form-hint {
            font-size: 12px;
            color: var(--text-muted);
            margin-top: 4px;
        }

        .modal-alert {
            padding: 10px 14px;
            border-radius: 6px;
            font-size: 13px;
            margin-bottom: 14px;
            display: none;
        }

        .modal-alert.error {
            display: block;
            background-color: var(--danger-bg);
            border: 1px solid var(--danger-border);
            color: var(--danger-text);
        }

        .btn-modal {
            padding: 8px 16px;
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            border-radius: 6px;
            cursor: pointer;
            border: 1px solid transparent;
        }

        .btn-modal-cancel {
            background-color: #ffffff;
            border-color: var(--border);
            color: var(--text-secondary);
        }

        .btn-modal-primary {
            background-color: var(--primary);
            color: #ffffff;
        }

        .btn-modal-danger {
            background-color: #dc2626;
            color: #ffffff;
        }

        .qa-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }

        .qa-table th, .qa-table td {
            border: 1px solid var(--border);
            padding: 8px 10px;
        }

        .qa-pass-pill {
            background-color: #dcfce7;
            color: #15803d;
            padding: 2px 6px;
            border-radius: 4px;
            font-weight: 700;
            font-size: 11px;
        }

        .toast-notification {
            position: fixed;
            bottom: 24px;
            right: 24px;
            padding: 12px 20px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.15);
            z-index: 99999;
            display: none;
            background-color: #0f172a;
            color: #ffffff;
        }

        .toast-notification.success {
            border-left: 4px solid #22c55e;
        }

        .toast-notification.error {
            border-left: 4px solid #ef4444;
        }

        @media print {
            .no-print {
                display: none !important;
            }
            body {
                background: #ffffff;
            }
            .container {
                max-width: 100%;
                margin: 0;
                padding: 0;
            }
        }

        @media (max-width: 860px) {
            .nav-links {
                display: none;
            }
            .stats-strip {
                grid-template-columns: 1fr;
            }
            .search-input {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <header class="navbar no-print">
        <div class="navbar-inner">
            <div class="nav-left">
                <a href="{{ url('/perpus/dashboard') }}" class="brand-group">
                    <div class="brand-logo">&#128218;</div>
                    <span class="brand-text">E-Perpustakaan</span>
                </a>
                <nav class="nav-links">
                    <a href="{{ url('/perpus/dashboard') }}" class="nav-link active">Katalog &amp; Sirkulasi</a>
                    <a href="{{ url('/perpus/laporan') }}" class="nav-link">Laporan Resmi</a>
                    <a href="{{ url('/perpus/kelola-buku') }}" class="nav-link">Panel Pustakawan</a>
                    <a href="{{ url('/perpus/pinjam-buku') }}" class="nav-link">Pinjam Mandiri</a>
                </nav>
            </div>

            <div class="nav-right">
                <div class="user-chip">
                    <span class="user-chip-name">{{ Auth::user()->name }}</span>
                    @if (Auth::user()->role === 'pustakawan')
                        <span class="role-tag pustakawan">Pustakawan</span>
                    @else
                        <span class="role-tag anggota">Anggota</span>
                    @endif
                </div>
                <form method="POST" action="{{ url('/perpus/logout') }}" style="margin: 0;">
                    @csrf
                    <button type="submit" class="btn-logout-nav">Keluar</button>
                </form>
            </div>
        </div>
    </header>

    <main class="container">
        <div class="page-top">
            <div>
                <h1>Katalog &amp; Sirkulasi Pustaka</h1>
                <p>Halo <strong>{{ Auth::user()->name }}</strong> ({{ Auth::user()->email }}) &middot; Kelola koleksi, ajukan peminjaman, dan ekspor laporan.</p>
            </div>
            <div class="top-actions no-print">
                <button type="button" class="btn btn-primary" onclick="bukaModalTambah()">
                    + Tambah Buku
                </button>
                <a id="btnPreviewPdf" href="{{ url('/perpus/laporan/pdf?status=Semua&mode=stream') }}" target="_blank" class="btn btn-outline">
                    Preview PDF
                </a>
                <a id="btnDownloadPdf" href="{{ url('/perpus/laporan/pdf?status=Semua&mode=download') }}" class="btn btn-pdf">
                    Download PDF
                </a>
                <a id="btnExportExcel" href="{{ url('/perpus/laporan/excel?status=Semua') }}" class="btn btn-excel">
                    Export Excel
                </a>
                <button type="button" onclick="window.print()" class="btn btn-outline">
                    Cetak
                </button>
            </div>
        </div>

        <div class="stats-strip">
            <div class="stat-box">
                <span class="stat-label">Total Judul</span>
                <span class="stat-val" id="statJudul">0</span>
            </div>
            <div class="stat-box">
                <span class="stat-label">Total Stok Fisik</span>
                <span class="stat-val" id="statStok">0</span>
            </div>
            <div class="stat-box">
                <span class="stat-label">Status Layanan</span>
                <span class="stat-val" style="font-size: 14px; color: #16a34a; display: flex; align-items: center;">
                    <span class="status-dot-active"></span> Online &amp; Siap
                </span>
            </div>
        </div>

        <div class="toolbar no-print">
            <div class="filter-pills">
                <button type="button" class="filter-pill active" onclick="ubahFilterStatus('Semua', this)">Semua</button>
                <button type="button" class="filter-pill" onclick="ubahFilterStatus('Tersedia', this)">Tersedia</button>
                <button type="button" class="filter-pill" onclick="ubahFilterStatus('Menipis', this)">Stok Menipis</button>
                <button type="button" class="filter-pill" onclick="ubahFilterStatus('Habis', this)">Habis</button>
                <span id="labelJumlahData" style="font-size: 12px; color: var(--text-muted); margin-left: 6px;">(Memuat...)</span>
            </div>
            <div>
                <input type="text" id="cariBukuInput" class="search-input" placeholder="Cari judul, penulis, atau kode...">
            </div>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th style="width: 55px; text-align: center;">No</th>
                        <th style="width: 110px;">Kode</th>
                        <th>Judul Buku</th>
                        <th style="width: 220px;">Penulis</th>
                        <th style="width: 130px; text-align: center;">Ketersediaan</th>
                        <th class="no-print" style="width: 160px; text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody id="tabelBukuBody">
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 36px; color: var(--text-muted);">
                            Memuat daftar koleksi buku...
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Bar Bawah: Pengujian Otorisasi Role (Modul 14) & QA Error Handling (Modul 16) -->
        <div class="bottom-bar no-print">
            <div class="bottom-bar-info">
                <strong>Otorisasi Role &amp; Pengujian Sistem:</strong>
                Akses rute khusus role atau buka panel QA untuk menguji validasi &amp; halaman 404.
            </div>
            <div class="bottom-bar-links">
                <a href="{{ url('/perpus/kelola-buku') }}" class="btn btn-outline">Kurasi Pustakawan</a>
                <a href="{{ url('/perpus/pinjam-buku') }}" class="btn btn-outline">Pinjam Mandiri</a>
                <button type="button" class="btn btn-outline" onclick="bukaModal('modalQA')">Laporan QA (Modul 16)</button>
                <a href="{{ url('/perpus/halaman-ngawur-tes-404') }}" target="_blank" class="btn btn-outline">Uji 404</a>
            </div>
        </div>
    </main>

    <!-- MODAL PEMINJAMAN BUKU -->
    <div id="modalPinjam" class="modal-backdrop">
        <div class="modal-card">
            <div class="modal-header">
                <h3>Formulir Peminjaman Koleksi Pustaka</h3>
                <button type="button" class="btn-close-modal" onclick="tutupModal('modalPinjam')">&times;</button>
            </div>
            <form id="formPinjamBuku" onsubmit="eksekusiPinjam(event)">
                <div class="modal-body">
                    <div id="alertPinjam" class="modal-alert"></div>
                    <div class="book-preview-box">
                        <input type="hidden" id="pinjamBukuId">
                        <div class="book-preview-title" id="pinjamBukuJudul">-</div>
                        <div class="book-preview-meta">
                            <span>Kode: <strong id="pinjamBukuKode">-</strong></span>
                            <span>Penulis: <span id="pinjamBukuPenulis">-</span></span>
                            <span>Sisa Stok: <strong id="pinjamBukuStok">-</strong></span>
                        </div>
                    </div>
                    <div class="form-group-modal">
                        <label for="inputHariPinjam">Durasi Peminjaman (Jumlah Hari):</label>
                        <input type="number" id="inputHariPinjam" value="7" min="1" required>
                        <div class="form-hint">Maksimal peminjaman adalah 14 hari kalender.</div>
                        <div class="preset-buttons">
                            <button type="button" class="btn-preset active" onclick="pilihDurasi(7, this)">7 Hari (Standar)</button>
                            <button type="button" class="btn-preset" onclick="pilihDurasi(14, this)">14 Hari (Maksimal)</button>
                            <button type="button" class="btn-preset danger-test" onclick="pilihDurasi(20, this)">20 Hari (Uji Exception 400)</button>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-modal btn-modal-cancel" onclick="tutupModal('modalPinjam')">Batal</button>
                    <button type="submit" id="btnSubmitPinjam" class="btn-modal btn-modal-primary">Konfirmasi Pinjam</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL KONFIRMASI HAPUS BUKU -->
    <div id="modalHapus" class="modal-backdrop">
        <div class="modal-card">
            <div class="modal-header">
                <h3>Konfirmasi Penghapusan Buku</h3>
                <button type="button" class="btn-close-modal" onclick="tutupModal('modalHapus')">&times;</button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="hapusBukuId">
                <p style="font-size: 14px; color: var(--text-secondary); margin-bottom: 12px;">
                    Apakah Anda yakin ingin menghapus buku berikut dari database perpustakaan?
                </p>
                <div class="book-preview-box" style="background-color: #fef2f2; border-color: #fecaca;">
                    <div class="book-preview-title" id="hapusBukuJudul" style="color: #991b1b;">-</div>
                    <div class="book-preview-meta" style="color: #b91c1c;">
                        <span>Kode: <strong id="hapusBukuKode">-</strong></span>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-modal btn-modal-cancel" onclick="tutupModal('modalHapus')">Batal</button>
                <button type="button" id="btnSubmitHapus" class="btn-modal btn-modal-danger" onclick="eksekusiHapus()">Ya, Hapus Buku</button>
            </div>
        </div>
    </div>

    <!-- MODAL REGISTRASI BUKU BARU -->
    <div id="modalTambah" class="modal-backdrop">
        <div class="modal-card">
            <div class="modal-header">
                <h3>Registrasi Buku Baru</h3>
                <button type="button" class="btn-close-modal" onclick="tutupModal('modalTambah')">&times;</button>
            </div>
            <form id="formTambahBukuModal" onsubmit="eksekusiTambahBuku(event)">
                <div class="modal-body">
                    <div id="alertTambah" class="modal-alert"></div>
                    <div class="form-group-modal">
                        <label for="modalKode">Kode Buku (Unik):</label>
                        <input type="text" id="modalKode" placeholder="Contoh: BK-005" required>
                        <div class="form-hint">
                            <button type="button" style="background:none; border:none; color: #2563eb; font-size: 11px; cursor: pointer; text-decoration: underline;" onclick="isiKodeDuplikat()">
                                Uji Validasi 422: Isi Kode Duplikat
                            </button>
                        </div>
                    </div>
                    <div class="form-group-modal">
                        <label for="modalJudul">Judul Buku Lengkap:</label>
                        <input type="text" id="modalJudul" placeholder="Masukkan judul buku" required>
                    </div>
                    <div class="form-group-modal">
                        <label for="modalPenulis">Nama Penulis:</label>
                        <input type="text" id="modalPenulis" placeholder="Nama penulis buku" required>
                    </div>
                    <div class="form-group-modal">
                        <label for="modalStok">Stok Eksemplar Fisik:</label>
                        <input type="number" id="modalStok" placeholder="Contoh: 10" min="0" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-modal btn-modal-cancel" onclick="tutupModal('modalTambah')">Batal</button>
                    <button type="submit" id="btnSubmitTambah" class="btn-modal btn-modal-primary">Simpan Buku</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL LAPORAN QA MODUL 16 -->
    <div id="modalQA" class="modal-backdrop">
        <div class="modal-card modal-lg">
            <div class="modal-header">
                <h3>Panel Pengujian SQA &amp; Error Handling (Modul 16)</h3>
                <button type="button" class="btn-close-modal" onclick="tutupModal('modalQA')">&times;</button>
            </div>
            <div class="modal-body">
                <table class="qa-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Skenario</th>
                            <th>Endpoint</th>
                            <th>Status</th>
                            <th>Uji</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td style="text-align: center;">1</td>
                            <td>Ambil Koleksi JSON</td>
                            <td><code>GET /api/buku</code></td>
                            <td><span class="qa-pass-pill">200 OK</span></td>
                            <td><a href="{{ url('/api/buku') }}" target="_blank" style="color: #2563eb;">Lihat JSON</a></td>
                        </tr>
                        <tr>
                            <td style="text-align: center;">2</td>
                            <td>Validasi Kode Duplikat</td>
                            <td><code>POST /api/buku</code></td>
                            <td><span class="qa-pass-pill">422</span></td>
                            <td><button type="button" style="background:none; border:none; color: #2563eb; cursor: pointer;" onclick="tutupModal('modalQA'); bukaModalTambah(); isiKodeDuplikat();">Uji 422</button></td>
                        </tr>
                        <tr>
                            <td style="text-align: center;">3</td>
                            <td>Exception Pinjam &gt; 14 Hari</td>
                            <td><code>POST /api/buku/{id}/simulasi-pinjam</code></td>
                            <td><span class="qa-pass-pill">400</span></td>
                            <td><button type="button" style="background:none; border:none; color: #2563eb; cursor: pointer;" onclick="tutupModal('modalQA'); if(seluruhBuku.length>0) bukaModalPinjam(seluruhBuku[0]); pilihDurasi(20, document.querySelector('.danger-test'));">Uji 20 Hari</button></td>
                        </tr>
                        <tr>
                            <td style="text-align: center;">4</td>
                            <td>Custom Error Page 404</td>
                            <td><code>GET /perpus/halaman-ngawur-tes-404</code></td>
                            <td><span class="qa-pass-pill">404</span></td>
                            <td><a href="{{ url('/perpus/halaman-ngawur-tes-404') }}" target="_blank" style="color: #2563eb;">Buka 404</a></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-modal btn-modal-primary" onclick="tutupModal('modalQA')">Tutup</button>
            </div>
        </div>
    </div>

    <div id="toastNotification" class="toast-notification"></div>

    <script>
        const API_URL = "{{ url('/api/buku') }}";
        const BASE_LAPORAN = "{{ url('/perpus/laporan') }}";
        let seluruhBuku = [];
        let statusFilterAktif = 'Semua';

        function bukaModal(id) {
            document.getElementById(id).classList.add('show');
        }

        function tutupModal(id) {
            document.getElementById(id).classList.remove('show');
            const alertBox = document.querySelector(`#${id} .modal-alert`);
            if (alertBox) {
                alertBox.className = 'modal-alert';
                alertBox.innerText = '';
            }
        }

        window.onclick = function(e) {
            if (e.target.classList.contains('modal-backdrop')) {
                e.target.classList.remove('show');
            }
        };

        function notifikasi(pesan, sukses = true) {
            const toast = document.getElementById('toastNotification');
            toast.className = 'toast-notification ' + (sukses ? 'success' : 'error');
            toast.innerText = (sukses ? '✓ ' : '✕ ') + pesan;
            toast.style.display = 'block';
            setTimeout(() => { toast.style.display = 'none'; }, 3500);
        }

        async function muatKatalogBuku() {
            try {
                const response = await fetch(API_URL, { headers: { 'Accept': 'application/json' } });
                const result = await response.json();
                if (response.ok && result.status) {
                    seluruhBuku = result.data;
                    terapkanFilterGabungan();
                    perbaruiStatistik(seluruhBuku);
                }
            } catch (err) {
                notifikasi('Gagal memuat data buku.', false);
            }
        }

        function ubahFilterStatus(status, btn) {
            statusFilterAktif = status;
            document.querySelectorAll('.filter-pill').forEach(p => p.classList.remove('active'));
            btn.classList.add('active');

            // Sinkronkan link Export PDF & Excel dengan filter aktif (Modul 17)
            document.getElementById('btnPreviewPdf').href = `${BASE_LAPORAN}/pdf?status=${status}&mode=stream`;
            document.getElementById('btnDownloadPdf').href = `${BASE_LAPORAN}/pdf?status=${status}&mode=download`;
            document.getElementById('btnExportExcel').href = `${BASE_LAPORAN}/excel?status=${status}`;

            terapkanFilterGabungan();
        }

        function terapkanFilterGabungan() {
            const keyword = document.getElementById('cariBukuInput').value.toLowerCase().trim();
            const hasil = seluruhBuku.filter(item => {
                const cocokCari = item.judul_buku.toLowerCase().includes(keyword) ||
                    item.penulis.toLowerCase().includes(keyword) ||
                    item.kode_buku.toLowerCase().includes(keyword);

                let cocokStatus = true;
                if (statusFilterAktif === 'Tersedia') cocokStatus = item.stok > 0;
                else if (statusFilterAktif === 'Menipis') cocokStatus = item.stok > 0 && item.stok <= 5;
                else if (statusFilterAktif === 'Habis') cocokStatus = item.stok <= 0;

                return cocokCari && cocokStatus;
            });
            renderTabelBuku(hasil);
        }

        function renderTabelBuku(daftar) {
            const tbody = document.getElementById('tabelBukuBody');
            document.getElementById('labelJumlahData').innerText = `(Menampilkan ${daftar.length} buku)`;

            if (daftar.length === 0) {
                tbody.innerHTML = `<tr><td colspan="6" style="text-align: center; padding: 36px; color: var(--text-muted);">Tidak ada koleksi buku yang sesuai.</td></tr>`;
                return;
            }

            let html = '';
            daftar.forEach((buku, index) => {
                let badge = `<span class="stock-badge ready">Tersedia (${buku.stok})</span>`;
                if (buku.stok <= 0) badge = `<span class="stock-badge empty">Habis (0)</span>`;
                else if (buku.stok <= 5) badge = `<span class="stock-badge low">Menipis (${buku.stok})</span>`;

                html += `
                    <tr>
                        <td style="text-align: center; color: var(--text-muted); font-weight: 600;">${index + 1}</td>
                        <td><span class="code-pill">${buku.kode_buku}</span></td>
                        <td><strong>${buku.judul_buku}</strong></td>
                        <td style="color: var(--text-secondary);">${buku.penulis}</td>
                        <td style="text-align: center;">${badge}</td>
                        <td class="no-print" style="text-align: center;">
                            <div class="action-btns">
                                <button type="button" class="btn-action-small btn-pinjam" onclick="bukaModalPinjamById(${buku.id})">Pinjam</button>
                                <button type="button" class="btn-action-small btn-hapus" onclick="bukaModalHapusById(${buku.id})">Hapus</button>
                            </div>
                        </td>
                    </tr>
                `;
            });
            tbody.innerHTML = html;
        }

        function perbaruiStatistik(daftar) {
            document.getElementById('statJudul').innerText = daftar.length + ' Judul';
            const totalStok = daftar.reduce((sum, item) => sum + (parseInt(item.stok) || 0), 0);
            document.getElementById('statStok').innerText = totalStok + ' Eksemplar';
        }

        document.getElementById('cariBukuInput').addEventListener('input', terapkanFilterGabungan);

        function bukaModalPinjamById(id) {
            const buku = seluruhBuku.find(b => b.id === id);
            if (buku) bukaModalPinjam(buku);
        }

        function bukaModalPinjam(buku) {
            document.getElementById('pinjamBukuId').value = buku.id;
            document.getElementById('pinjamBukuJudul').innerText = buku.judul_buku;
            document.getElementById('pinjamBukuKode').innerText = buku.kode_buku;
            document.getElementById('pinjamBukuPenulis').innerText = buku.penulis;
            document.getElementById('pinjamBukuStok').innerText = buku.stok + ' eksemplar';
            document.getElementById('inputHariPinjam').value = 7;
            document.querySelectorAll('#modalPinjam .btn-preset').forEach(b => b.classList.remove('active'));
            document.querySelector('#modalPinjam .btn-preset').classList.add('active');
            bukaModal('modalPinjam');
        }

        function pilihDurasi(hari, btn) {
            document.getElementById('inputHariPinjam').value = hari;
            document.querySelectorAll('#modalPinjam .btn-preset').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
        }

        async function eksekusiPinjam(e) {
            e.preventDefault();
            const id = document.getElementById('pinjamBukuId').value;
            const hari = parseInt(document.getElementById('inputHariPinjam').value) || 7;
            const alertBox = document.getElementById('alertPinjam');
            const res = await fetch(`${API_URL}/${id}/simulasi-pinjam`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                body: JSON.stringify({ hari_pinjam: hari })
            });
            const json = await res.json();
            if (res.ok && json.status) {
                tutupModal('modalPinjam');
                notifikasi(json.pesan, true);
                muatKatalogBuku();
            } else {
                alertBox.className = 'modal-alert error';
                alertBox.innerText = '✕ ' + (json.pesan || 'Peminjaman ditolak.');
            }
        }

        function bukaModalHapusById(id) {
            const buku = seluruhBuku.find(b => b.id === id);
            if (!buku) return;
            document.getElementById('hapusBukuId').value = buku.id;
            document.getElementById('hapusBukuJudul').innerText = buku.judul_buku;
            document.getElementById('hapusBukuKode').innerText = buku.kode_buku;
            bukaModal('modalHapus');
        }

        async function eksekusiHapus() {
            const id = document.getElementById('hapusBukuId').value;
            const res = await fetch(`${API_URL}/${id}`, { method: 'DELETE', headers: { 'Accept': 'application/json' } });
            const json = await res.json();
            tutupModal('modalHapus');
            if (res.ok && json.status) {
                notifikasi(json.pesan, true);
                muatKatalogBuku();
            } else {
                notifikasi(json.pesan || 'Gagal menghapus buku.', false);
            }
        }

        function bukaModalTambah() {
            document.getElementById('formTambahBukuModal').reset();
            bukaModal('modalTambah');
        }

        function isiKodeDuplikat() {
            document.getElementById('modalKode').value = seluruhBuku.length > 0 ? seluruhBuku[0].kode_buku : 'BK-001';
            document.getElementById('modalJudul').value = 'Buku Uji Duplikasi Kode';
            document.getElementById('modalPenulis').value = 'Tester QA';
            document.getElementById('modalStok').value = '5';
        }

        async function eksekusiTambahBuku(e) {
            e.preventDefault();
            const alertBox = document.getElementById('alertTambah');
            const payload = {
                kode_buku: document.getElementById('modalKode').value.trim(),
                judul_buku: document.getElementById('modalJudul').value.trim(),
                penulis: document.getElementById('modalPenulis').value.trim(),
                stok: parseInt(document.getElementById('modalStok').value) || 0
            };
            const res = await fetch(API_URL, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                body: JSON.stringify(payload)
            });
            const json = await res.json();
            if (res.status === 201) {
                tutupModal('modalTambah');
                notifikasi('Buku baru berhasil ditambahkan.', true);
                muatKatalogBuku();
            } else {
                const errMsg = json.errors ? Object.values(json.errors)[0][0] : json.pesan;
                alertBox.className = 'modal-alert error';
                alertBox.innerText = '✕ ' + (errMsg || 'Validasi gagal.');
            }
        }

        document.addEventListener('DOMContentLoaded', muatKatalogBuku);
    </script>
</body>
</html>
