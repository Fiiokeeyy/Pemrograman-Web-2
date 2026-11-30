<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Koleksi Pustaka - E-Perpustakaan</title>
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
            --danger-text: #b91c1c;
            --danger-bg: #fef2f2;
            --danger-border: #fecaca;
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
            cursor: pointer;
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
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 16px;
            margin-bottom: 24px;
        }

        .page-title h1 {
            font-size: 22px;
            font-weight: 800;
            color: var(--text-main);
            letter-spacing: -0.02em;
        }

        .page-title p {
            font-size: 14px;
            color: var(--text-secondary);
            margin-top: 2px;
        }

        .header-btns {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .btn-primary-action {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background-color: var(--primary);
            color: #ffffff;
            border: none;
            padding: 9px 16px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.15s ease;
        }

        .btn-primary-action:hover {
            background-color: var(--primary-hover);
        }

        .btn-qa-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background-color: #eff6ff;
            color: #1e40af;
            border: 1px solid #bfdbfe;
            padding: 9px 14px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .btn-qa-badge:hover {
            background-color: #dbeafe;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            margin-bottom: 24px;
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
            letter-spacing: -0.02em;
        }

        .status-dot-active {
            display: inline-block;
            width: 8px;
            height: 8px;
            background-color: #16a34a;
            border-radius: 50%;
            margin-right: 6px;
        }

        .toolbar {
            background-color: var(--bg-surface);
            border: 1px solid var(--border);
            border-radius: 8px 8px 0 0;
            padding: 14px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        .toolbar-info {
            font-size: 13px;
            font-weight: 600;
            color: var(--text-secondary);
        }

        .search-input {
            width: 340px;
            padding: 8px 14px;
            font-family: inherit;
            font-size: 13px;
            border: 1px solid var(--border);
            border-radius: 6px;
            outline: none;
            background-color: var(--bg-page);
            transition: border-color 0.15s ease;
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
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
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
            padding: 14px 18px;
            border-bottom: 1px solid var(--border);
            color: var(--text-main);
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
            display: inline-flex;
            align-items: center;
            gap: 4px;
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

        .stock-badge.empty {
            background-color: #f1f5f9;
            color: var(--text-muted);
            border: 1px solid #cbd5e1;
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
            font-size: 12px;
            font-weight: 600;
            border-radius: 4px;
            cursor: pointer;
            border: 1px solid transparent;
            transition: all 0.15s ease;
            text-decoration: none;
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

        /* =========================================================================
           MODAL POPUP SYSTEM (CUSTOM ACCESSIBLE MODALS)
           ========================================================================= */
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
            animation: fadeIn 0.15s ease;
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
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.15), 0 8px 10px -6px rgba(0, 0, 0, 0.1);
            animation: scaleIn 0.2s ease;
            overflow: hidden;
        }

        .modal-card.modal-lg {
            max-width: 680px;
        }

        .modal-header {
            padding: 18px 24px;
            border-bottom: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .modal-header h3 {
            font-size: 16px;
            font-weight: 700;
            color: var(--text-main);
        }

        .btn-close-modal {
            background: none;
            border: none;
            font-size: 22px;
            line-height: 1;
            color: var(--text-muted);
            cursor: pointer;
            padding: 4px;
            border-radius: 4px;
        }

        .btn-close-modal:hover {
            color: var(--text-main);
            background-color: #f1f5f9;
        }

        .modal-body {
            padding: 22px 24px;
        }

        .modal-footer {
            padding: 16px 24px;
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
            padding: 14px 16px;
            margin-bottom: 18px;
        }

        .book-preview-title {
            font-size: 15px;
            font-weight: 700;
            color: var(--text-main);
            margin-bottom: 4px;
        }

        .book-preview-meta {
            font-size: 13px;
            color: var(--text-secondary);
            display: flex;
            gap: 16px;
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
            font-size: 12px;
            font-weight: 600;
            border-radius: 6px;
            cursor: pointer;
            border: 1px solid var(--border);
            background-color: #ffffff;
            color: var(--text-secondary);
            transition: all 0.15s ease;
        }

        .btn-preset:hover {
            border-color: var(--accent);
            color: var(--accent);
        }

        .btn-preset.active {
            background-color: #eff6ff;
            border-color: #bfdbfe;
            color: #1e40af;
            font-weight: 700;
        }

        .btn-preset.danger-test {
            background-color: #fff1f2;
            border-color: #fecdd3;
            color: #be123c;
        }

        .btn-preset.danger-test:hover {
            background-color: #ffe4e6;
        }

        .form-group-modal {
            margin-bottom: 16px;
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
            background-color: #ffffff;
            transition: border-color 0.15s ease;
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
            padding: 12px 16px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 16px;
            display: none;
            line-height: 1.5;
        }

        .modal-alert.error {
            display: block;
            background-color: var(--danger-bg);
            border: 1px solid var(--danger-border);
            color: var(--danger-text);
        }

        .modal-alert.success {
            display: block;
            background-color: var(--success-bg);
            border: 1px solid var(--success-border);
            color: var(--success-text);
        }

        .btn-modal {
            padding: 8px 16px;
            font-size: 13px;
            font-weight: 600;
            border-radius: 6px;
            cursor: pointer;
            border: none;
            transition: all 0.15s ease;
        }

        .btn-modal-cancel {
            background-color: #ffffff;
            border: 1px solid var(--border);
            color: var(--text-secondary);
        }

        .btn-modal-cancel:hover {
            background-color: #f1f5f9;
            color: var(--text-main);
        }

        .btn-modal-primary {
            background-color: var(--primary);
            color: #ffffff;
        }

        .btn-modal-primary:hover {
            background-color: var(--primary-hover);
        }

        .btn-modal-danger {
            background-color: #dc2626;
            color: #ffffff;
        }

        .btn-modal-danger:hover {
            background-color: #b91c1c;
        }

        .qa-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
            margin-top: 10px;
        }

        .qa-table th, .qa-table td {
            border: 1px solid var(--border);
            padding: 8px 10px;
        }

        .qa-table th {
            background-color: #f1f5f9;
            font-weight: 700;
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
            animation: slideUp 0.2s ease;
        }

        .toast-notification.success {
            background-color: #0f172a;
            color: #ffffff;
            border-left: 4px solid #22c55e;
        }

        .toast-notification.error {
            background-color: #0f172a;
            color: #ffffff;
            border-left: 4px solid #ef4444;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes scaleIn {
            from { transform: scale(0.96); opacity: 0; }
            to { transform: scale(1); opacity: 1; }
        }

        @keyframes slideUp {
            from { transform: translateY(20px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        @media (max-width: 860px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }
            .search-input {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <header class="navbar">
        <div class="navbar-inner">
            <a href="{{ url('/perpus/dashboard') }}" class="brand-link">
                <div class="brand-icon">&#128218;</div>
                <span>E-Perpustakaan</span>
            </a>
            <div class="nav-actions">
                <a href="{{ url('/perpus/laporan') }}" class="btn-nav">
                    &#128196; Laporan &amp; Export
                </a>
                <button type="button" class="btn-nav" onclick="bukaModalQA()">
                    &#128030; Laporan Pengujian Modul 16
                </button>
                <a href="{{ url('/perpus/dashboard') }}" class="btn-nav">
                    &larr; Kembali ke Dashboard
                </a>
            </div>
        </div>
    </header>

    <main class="container">
        <div class="page-header">
            <div class="page-title">
                <h1>Katalog Koleksi Pustaka</h1>
                <p>Informasi inventaris buku fisik, ketersediaan stok, dan sirkulasi peminjaman kampus</p>
            </div>
            <div class="header-btns">
                <button type="button" class="btn-primary-action" onclick="bukaModalTambah()">
                    + Registrasi Buku Baru
                </button>
            </div>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-label">Total Judul Koleksi</div>
                <div class="stat-val" id="statJudul">0 <span style="font-size: 13px; font-weight: 500; color: var(--text-muted);">Judul</span></div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Total Stok Fisik</div>
                <div class="stat-val" id="statStok">0 <span style="font-size: 13px; font-weight: 500; color: var(--text-muted);">Eksemplar</span></div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Status Layanan Sirkulasi</div>
                <div class="stat-val" style="font-size: 16px; color: #16a34a; display: flex; align-items: center; margin-top: 4px;">
                    <span class="status-dot-active"></span> Sistem Siap & Online
                </div>
            </div>
        </div>

        <div class="toolbar">
            <div class="toolbar-info">
                Daftar Koleksi Aktif <span id="labelJumlahData" style="font-weight: 400; color: var(--text-muted); margin-left: 4px;">(Memuat...)</span>
            </div>
            <div>
                <input type="text" id="cariBukuInput" class="search-input" placeholder="Ketik judul buku, nama penulis, atau kode...">
            </div>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th style="width: 60px; text-align: center;">No</th>
                        <th style="width: 110px;">Kode</th>
                        <th>Judul Buku</th>
                        <th style="width: 220px;">Penulis</th>
                        <th style="width: 130px; text-align: center;">Ketersediaan</th>
                        <th style="width: 160px; text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody id="tabelBukuBody">
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 36px; color: var(--text-muted);">
                            Memuat daftar buku dari basis data...
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </main>

    <!-- =========================================================================
         1. MODAL PEMINJAMAN BUKU (DENGAN UJI EXCEPTION HANDLING MODUL 16)
         ========================================================================= -->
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
                        <div class="form-hint">Aturan Modul 16: Maksimal peminjaman adalah 14 hari kalender.</div>

                        <div class="preset-buttons">
                            <button type="button" class="btn-preset active" onclick="pilihDurasi(7, this)">7 Hari (Standar)</button>
                            <button type="button" class="btn-preset" onclick="pilihDurasi(14, this)">14 Hari (Batas Maksimal)</button>
                            <button type="button" class="btn-preset danger-test" onclick="pilihDurasi(20, this)" title="Menguji Exception Handling jika melebihi 14 hari">
                                &#9888; 20 Hari (Uji Exception 400)
                            </button>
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

    <!-- =========================================================================
         2. MODAL KONFIRMASI HAPUS BUKU
         ========================================================================= -->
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
                <p style="font-size: 12px; color: var(--danger-text);">
                    &#9888; Tindakan ini bersifat permanen dan data buku akan dihapus dari tabel <code>bukus</code>.
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-modal btn-modal-cancel" onclick="tutupModal('modalHapus')">Batal</button>
                <button type="button" id="btnSubmitHapus" class="btn-modal btn-modal-danger" onclick="eksekusiHapus()">Ya, Hapus Buku</button>
            </div>
        </div>
    </div>

    <!-- =========================================================================
         3. MODAL REGISTRASI BUKU BARU
         ========================================================================= -->
    <div id="modalTambah" class="modal-backdrop">
        <div class="modal-card">
            <div class="modal-header">
                <h3>Registrasi Buku Baru ke Perpustakaan</h3>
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
                                Uji Validasi 422: Isi Kode Duplikat (BK-001)
                            </button>
                        </div>
                    </div>

                    <div class="form-group-modal">
                        <label for="modalJudul">Judul Buku Lengkap:</label>
                        <input type="text" id="modalJudul" placeholder="Masukkan judul buku" required>
                    </div>

                    <div class="form-group-modal">
                        <label for="modalPenulis">Nama Penulis / Pengarang:</label>
                        <input type="text" id="modalPenulis" placeholder="Nama penulis buku" required>
                    </div>

                    <div class="form-group-modal">
                        <label for="modalStok">Stok Eksemplar Fisik:</label>
                        <input type="number" id="modalStok" placeholder="Contoh: 10" min="0" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-modal btn-modal-cancel" onclick="tutupModal('modalTambah')">Batal</button>
                    <button type="submit" id="btnSubmitTambah" class="btn-modal btn-modal-primary">Simpan ke Katalog</button>
                </div>
            </form>
        </div>
    </div>

    <!-- =========================================================================
         4. MODAL LAPORAN QA & DEBUGGING (MODUL 16)
         ========================================================================= -->
    <div id="modalQA" class="modal-backdrop">
        <div class="modal-card modal-lg">
            <div class="modal-header">
                <h3>Laporan Pengujian SQA & Error Handling (Modul 16)</h3>
                <button type="button" class="btn-close-modal" onclick="tutupModal('modalQA')">&times;</button>
            </div>
            <div class="modal-body">
                <p style="font-size: 13px; color: var(--text-secondary); margin-bottom: 12px;">
                    Daftar skenario pengujian penjaminan mutu perangkat lunak pada proyek E-Perpustakaan:
                </p>
                <div style="overflow-x: auto;">
                    <table class="qa-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Skenario</th>
                                <th>Input / Endpoint</th>
                                <th>Output Status</th>
                                <th>Aksi Langsung</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td style="text-align: center;">1</td>
                                <td>Akses Katalog SPA</td>
                                <td><code>GET /perpus/katalog-api</code></td>
                                <td><span class="qa-pass-pill">200 OK</span></td>
                                <td><span style="color: var(--text-muted); font-size: 11px;">Halaman ini aktif</span></td>
                            </tr>
                            <tr>
                                <td style="text-align: center;">2</td>
                                <td>Ambil Koleksi JSON</td>
                                <td><code>GET /api/buku</code></td>
                                <td><span class="qa-pass-pill">200 OK</span></td>
                                <td><a href="{{ url('/api/buku') }}" target="_blank" style="color: #2563eb; font-weight: 600;">Lihat JSON &rarr;</a></td>
                            </tr>
                            <tr>
                                <td style="text-align: center;">3</td>
                                <td>Input Buku Baru Valid</td>
                                <td><code>POST /api/buku</code></td>
                                <td><span class="qa-pass-pill">201 Created</span></td>
                                <td><button type="button" style="background:none; border:none; color: #2563eb; cursor: pointer; text-decoration: underline;" onclick="tutupModal('modalQA'); bukaModalTambah();">Uji Tambah</button></td>
                            </tr>
                            <tr>
                                <td style="text-align: center;">4</td>
                                <td>Validasi Kode Duplikat</td>
                                <td><code>POST /api/buku</code> (Kode sama)</td>
                                <td><span class="qa-pass-pill">422 Unprocessable</span></td>
                                <td><button type="button" style="background:none; border:none; color: #2563eb; cursor: pointer; text-decoration: underline;" onclick="tutupModal('modalQA'); bukaModalTambah(); isiKodeDuplikat();">Uji 422</button></td>
                            </tr>
                            <tr>
                                <td style="text-align: center;">5</td>
                                <td>Exception Pinjam > 14 Hari</td>
                                <td><code>POST /api/buku/{id}/simulasi-pinjam</code></td>
                                <td><span class="qa-pass-pill">400 Bad Request</span></td>
                                <td><button type="button" style="background:none; border:none; color: #2563eb; cursor: pointer; text-decoration: underline;" onclick="tutupModal('modalQA'); if(seluruhBuku.length>0) bukaModalPinjam(seluruhBuku[0]); pilihDurasi(20, document.querySelector('.danger-test'));">Uji 20 Hari</button></td>
                            </tr>
                            <tr>
                                <td style="text-align: center;">6</td>
                                <td>Custom Error Page 404</td>
                                <td><code>GET /perpus/halaman-ngawur-tes</code></td>
                                <td><span class="qa-pass-pill">404 Custom View</span></td>
                                <td><a href="{{ url('/perpus/halaman-ngawur-tes-404') }}" target="_blank" style="color: #2563eb; font-weight: 600;">Buka 404 &rarr;</a></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-modal btn-modal-primary" onclick="tutupModal('modalQA')">Tutup Laporan</button>
            </div>
        </div>
    </div>

    <div id="toastNotification" class="toast-notification"></div>

    <script>
        const API_URL = "{{ url('/api/buku') }}";
        let seluruhBuku = [];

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

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                document.querySelectorAll('.modal-backdrop.show').forEach(m => m.classList.remove('show'));
            }
        });

        function notifikasi(pesan, sukses = true) {
            const toast = document.getElementById('toastNotification');
            toast.className = 'toast-notification ' + (sukses ? 'success' : 'error');
            toast.innerText = (sukses ? '✓ ' : '✕ ') + pesan;
            toast.style.display = 'block';
            setTimeout(() => {
                toast.style.display = 'none';
            }, 3500);
        }

        async function muatKatalogBuku() {
            try {
                const response = await fetch(API_URL, {
                    headers: { 'Accept': 'application/json' }
                });
                const result = await response.json();

                if (response.ok && result.status) {
                    seluruhBuku = result.data;
                    renderTabelBuku(seluruhBuku);
                    perbaruiStatistik(seluruhBuku);
                } else {
                    notifikasi('Gagal memuat katalog buku.', false);
                }
            } catch (err) {
                console.error(err);
                notifikasi('Terjadi gangguan jaringan saat memuat data.', false);
            }
        }

        function renderTabelBuku(daftar) {
            const tbody = document.getElementById('tabelBukuBody');
            const label = document.getElementById('labelJumlahData');

            label.innerText = `(Menampilkan ${daftar.length} buku)`;

            if (daftar.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 36px; color: var(--text-muted);">
                            Tidak ada koleksi buku yang cocok dengan kriteria pencarian.
                        </td>
                    </tr>
                `;
                return;
            }

            let html = '';
            daftar.forEach((buku, index) => {
                const statusBadge = buku.stok > 0 
                    ? `<span class="stock-badge ready">Tersedia (${buku.stok})</span>`
                    : `<span class="stock-badge empty">Stok Habis</span>`;

                html += `
                    <tr>
                        <td style="text-align: center; font-weight: 600; color: var(--text-muted);">${index + 1}</td>
                        <td><span class="code-pill">${buku.kode_buku}</span></td>
                        <td><strong style="color: var(--text-main); font-size: 14px;">${buku.judul_buku}</strong></td>
                        <td style="color: var(--text-secondary);">${buku.penulis}</td>
                        <td style="text-align: center;">${statusBadge}</td>
                        <td style="text-align: center;">
                            <div class="action-btns">
                                <button type="button" class="btn-action-small btn-pinjam" onclick="bukaModalPinjamById(${buku.id})">
                                    Pinjam
                                </button>
                                <button type="button" class="btn-action-small btn-hapus" onclick="bukaModalHapusById(${buku.id})">
                                    Hapus
                                </button>
                            </div>
                        </td>
                    </tr>
                `;
            });

            tbody.innerHTML = html;
        }

        function perbaruiStatistik(daftar) {
            document.getElementById('statJudul').innerHTML = `${daftar.length} <span style="font-size: 13px; font-weight: 500; color: var(--text-muted);">Judul</span>`;
            const totalStok = daftar.reduce((sum, item) => sum + (parseInt(item.stok) || 0), 0);
            document.getElementById('statStok').innerHTML = `${totalStok} <span style="font-size: 13px; font-weight: 500; color: var(--text-muted);">Eksemplar</span>`;
        }

        document.getElementById('cariBukuInput').addEventListener('input', function(e) {
            const keyword = e.target.value.toLowerCase().trim();
            const hasilFilter = seluruhBuku.filter(item => 
                item.judul_buku.toLowerCase().includes(keyword) ||
                item.penulis.toLowerCase().includes(keyword) ||
                item.kode_buku.toLowerCase().includes(keyword)
            );
            renderTabelBuku(hasilFilter);
        });

        // =========================================================================
        // HANDLER MODAL PINJAM BUKU (DENGAN UJI EXCEPTION HANDLING)
        // =========================================================================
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

            const alertBox = document.getElementById('alertPinjam');
            alertBox.className = 'modal-alert';
            alertBox.innerText = '';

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
            const btn = document.getElementById('btnSubmitPinjam');
            const alertBox = document.getElementById('alertPinjam');

            btn.disabled = true;
            btn.innerText = 'Memproses...';
            alertBox.className = 'modal-alert';
            alertBox.innerText = '';

            try {
                const res = await fetch(`${API_URL}/${id}/simulasi-pinjam`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ hari_pinjam: hari })
                });

                const json = await res.json();

                if (res.ok && json.status) {
                    tutupModal('modalPinjam');
                    notifikasi(json.pesan, true);
                    muatKatalogBuku();
                } else {
                    // Exception Handling Modul 16 (400 Bad Request)
                    alertBox.className = 'modal-alert error';
                    alertBox.innerText = '✕ ' + (json.pesan || 'Peminjaman ditolak oleh sistem!');
                }
            } catch (err) {
                console.error(err);
                alertBox.className = 'modal-alert error';
                alertBox.innerText = '✕ Terjadi kesalahan koneksi saat memproses peminjaman.';
            } finally {
                btn.disabled = false;
                btn.innerText = 'Konfirmasi Pinjam';
            }
        }

        // =========================================================================
        // HANDLER MODAL HAPUS BUKU
        // =========================================================================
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
            const btn = document.getElementById('btnSubmitHapus');

            btn.disabled = true;
            btn.innerText = 'Menghapus...';

            try {
                const res = await fetch(`${API_URL}/${id}`, {
                    method: 'DELETE',
                    headers: { 'Accept': 'application/json' }
                });

                const json = await res.json();
                tutupModal('modalHapus');

                if (res.ok && json.status) {
                    notifikasi(json.pesan, true);
                    muatKatalogBuku();
                } else {
                    notifikasi(json.pesan || 'Gagal menghapus data buku.', false);
                }
            } catch (err) {
                console.error(err);
                notifikasi('Terjadi kesalahan jaringan saat menghapus.', false);
            } finally {
                btn.disabled = false;
                btn.innerText = 'Ya, Hapus Buku';
            }
        }

        // =========================================================================
        // HANDLER MODAL TAMBAH BUKU
        // =========================================================================
        function bukaModalTambah() {
            document.getElementById('formTambahBukuModal').reset();
            const alertBox = document.getElementById('alertTambah');
            alertBox.className = 'modal-alert';
            alertBox.innerText = '';
            bukaModal('modalTambah');
            setTimeout(() => document.getElementById('modalKode').focus(), 150);
        }

        function isiKodeDuplikat() {
            if (seluruhBuku.length > 0) {
                document.getElementById('modalKode').value = seluruhBuku[0].kode_buku;
                document.getElementById('modalJudul').value = 'Buku Pengujian Duplikasi Kode';
                document.getElementById('modalPenulis').value = 'Tester QA';
                document.getElementById('modalStok').value = '5';
            } else {
                document.getElementById('modalKode').value = 'BK-001';
            }
        }

        async function eksekusiTambahBuku(e) {
            e.preventDefault();
            const btn = document.getElementById('btnSubmitTambah');
            const alertBox = document.getElementById('alertTambah');

            btn.disabled = true;
            btn.innerText = 'Menyimpan...';
            alertBox.className = 'modal-alert';
            alertBox.innerText = '';

            const payload = {
                kode_buku: document.getElementById('modalKode').value.trim(),
                judul_buku: document.getElementById('modalJudul').value.trim(),
                penulis: document.getElementById('modalPenulis').value.trim(),
                stok: parseInt(document.getElementById('modalStok').value) || 0
            };

            try {
                const res = await fetch(API_URL, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify(payload)
                });

                const json = await res.json();

                if (res.status === 201) {
                    tutupModal('modalTambah');
                    notifikasi('Buku baru berhasil didaftarkan ke koleksi perpustakaan.', true);
                    muatKatalogBuku();
                } else if (res.status === 422) {
                    // Validasi Duplikasi Kode (Modul 16 Positive/Negative Test)
                    const errMsg = json.errors ? Object.values(json.errors)[0][0] : json.pesan;
                    alertBox.className = 'modal-alert error';
                    alertBox.innerText = '✕ ' + (errMsg || 'Validasi data buku gagal!');
                } else {
                    alertBox.className = 'modal-alert error';
                    alertBox.innerText = '✕ ' + (json.pesan || 'Gagal menyimpan buku.');
                }
            } catch (err) {
                console.error(err);
                alertBox.className = 'modal-alert error';
                alertBox.innerText = '✕ Terjadi kesalahan koneksi server.';
            } finally {
                btn.disabled = false;
                btn.innerText = 'Simpan ke Katalog';
            }
        }

        // =========================================================================
        // HANDLER MODAL LAPORAN QA MODUL 16
        // =========================================================================
        function bukaModalQA() {
            bukaModal('modalQA');
        }

        document.addEventListener('DOMContentLoaded', muatKatalogBuku);
    </script>
</body>
</html>
