<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Pustaka Interaktif (RESTful API) - E-Perpustakaan</title>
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
            margin: 32px auto;
            padding: 0 20px;
        }

        .page-header {
            background-color: var(--bg-surface);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 24px 28px;
            margin-bottom: 24px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 16px;
        }

        .page-title h1 {
            font-size: 22px;
            font-weight: 700;
            color: var(--text-main);
            letter-spacing: -0.02em;
            margin-bottom: 4px;
        }

        .page-title p {
            font-size: 14px;
            color: var(--text-secondary);
        }

        .api-status-badge {
            font-family: monospace;
            font-size: 12px;
            font-weight: 700;
            background-color: #f1f5f9;
            border: 1px solid #cbd5e1;
            padding: 6px 12px;
            border-radius: 6px;
            color: var(--primary);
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
            padding: 18px 20px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
        }

        .stat-label {
            font-size: 13px;
            font-weight: 600;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 6px;
        }

        .stat-val {
            font-size: 24px;
            font-weight: 800;
            color: var(--text-main);
            letter-spacing: -0.02em;
        }

        .alert-box {
            display: none;
            padding: 12px 16px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 20px;
        }

        .alert-box.success {
            display: block;
            background-color: var(--success-bg);
            border: 1px solid var(--success-border);
            color: var(--success-text);
        }

        .alert-box.error {
            display: block;
            background-color: var(--danger-bg);
            border: 1px solid var(--danger-border);
            color: var(--danger-text);
        }

        /* Form Card */
        .form-section {
            background-color: var(--bg-surface);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 22px 24px;
            margin-bottom: 24px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
        }

        .form-section h3 {
            font-size: 15px;
            font-weight: 700;
            color: var(--text-main);
            margin-bottom: 14px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 140px 1.5fr 1fr 100px auto;
            gap: 12px;
            align-items: flex-end;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .form-group label {
            font-size: 12px;
            font-weight: 600;
            color: var(--text-muted);
            margin-bottom: 5px;
        }

        .form-group input {
            padding: 9px 12px;
            font-family: inherit;
            font-size: 13px;
            border: 1px solid var(--border);
            border-radius: 6px;
            outline: none;
            transition: border-color 0.15s ease;
        }

        .form-group input:focus {
            border-color: var(--accent);
        }

        .btn-submit {
            background-color: var(--primary);
            color: #ffffff;
            border: none;
            padding: 9px 18px;
            border-radius: 6px;
            font-family: inherit;
            font-weight: 600;
            font-size: 13px;
            cursor: pointer;
            height: 38px;
            transition: background-color 0.15s ease;
            white-space: nowrap;
        }

        .btn-submit:hover {
            background-color: var(--primary-hover);
        }

        /* Toolbar Table */
        .toolbar {
            background-color: var(--bg-surface);
            border: 1px solid var(--border);
            border-radius: 8px 8px 0 0;
            padding: 16px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid var(--border);
            flex-wrap: wrap;
            gap: 12px;
        }

        .search-input {
            padding: 8px 14px;
            font-family: inherit;
            font-size: 13px;
            border: 1px solid var(--border);
            border-radius: 6px;
            width: 260px;
            outline: none;
            transition: border-color 0.15s ease;
        }

        .search-input:focus {
            border-color: var(--accent);
        }

        .table-wrapper {
            background-color: var(--bg-surface);
            border: 1px solid var(--border);
            border-top: none;
            border-radius: 0 0 8px 8px;
            overflow-x: auto;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
            text-align: left;
        }

        thead {
            background-color: #f1f5f9;
        }

        th {
            padding: 12px 18px;
            font-weight: 600;
            color: var(--text-secondary);
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            border-bottom: 1px solid var(--border);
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

        .kode-badge {
            font-family: monospace;
            font-size: 12px;
            font-weight: 700;
            background-color: #f1f5f9;
            border: 1px solid #cbd5e1;
            padding: 3px 8px;
            border-radius: 4px;
        }

        .stok-badge {
            font-weight: 700;
            font-size: 13px;
        }

        .stok-aman {
            color: var(--success-text);
        }

        .stok-tipis {
            color: var(--danger-text);
        }

        .btn-table {
            padding: 5px 10px;
            font-size: 12px;
            font-weight: 600;
            border-radius: 4px;
            cursor: pointer;
            border: 1px solid transparent;
            transition: all 0.15s ease;
        }

        .btn-hapus {
            background-color: #fff1f2;
            color: #e11d48;
            border-color: #fecdd3;
        }

        .btn-hapus:hover {
            background-color: #ffe4e6;
            color: #be123c;
        }

        .btn-pinjam {
            background-color: #eff6ff;
            color: var(--accent);
            border-color: #bfdbfe;
            margin-right: 4px;
        }

        .btn-pinjam:hover {
            background-color: #dbeafe;
        }

        @media (max-width: 860px) {
            .form-grid {
                grid-template-columns: 1fr;
            }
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
    @include('partials.tugas_nav', ['tugasAktif' => 'perpus-katalog'])

    <div class="container">
        <div class="page-header">
            <div class="page-title">
                <h1>Katalog Pustaka Interaktif (RESTful API)</h1>
                <p>Single Page Application (SPA) Consumer &middot; Endpoint <code>/api/buku</code> &middot; Tugas Modul 15 & 16</p>
            </div>
            <div class="api-status-badge" id="apiStatusBadge">
                STATUS: CONNECTED (200 OK)
            </div>
        </div>

        <div id="alertBox" class="alert-box"></div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-label">Total Judul Buku</div>
                <div class="stat-val" id="statJudul">0 <span style="font-size: 14px; font-weight: 500; color: var(--text-muted);">Judul</span></div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Total Stok Fisik</div>
                <div class="stat-val" id="statStok">0 <span style="font-size: 14px; font-weight: 500; color: var(--text-muted);">Eksemplar</span></div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Arsitektur Endpoint</div>
                <div class="stat-val" style="color: var(--primary); font-size: 18px; line-height: 1.6;">RESTful JSON API</div>
            </div>
        </div>

        <div class="form-section">
            <h3>Tambah Buku Baru ke Katalog (POST /api/buku)</h3>
            <form id="formTambahBuku" class="form-grid">
                <div class="form-group">
                    <label>Kode Buku</label>
                    <input type="text" id="inputKode" placeholder="Contoh: BK-004" required>
                </div>
                <div class="form-group">
                    <label>Judul Buku</label>
                    <input type="text" id="inputJudul" placeholder="Judul lengkap buku" required>
                </div>
                <div class="form-group">
                    <label>Penulis</label>
                    <input type="text" id="inputPenulis" placeholder="Nama penulis" required>
                </div>
                <div class="form-group">
                    <label>Stok</label>
                    <input type="number" id="inputStok" placeholder="0" min="0" required>
                </div>
                <button type="submit" id="btnSimpan" class="btn-submit">+ Tambah Buku</button>
            </form>
        </div>

        <div class="toolbar">
            <div>
                <strong style="font-size: 14px; color: var(--text-main);">Daftar Koleksi Buku Aktif</strong>
                <span id="labelJumlahData" style="font-size: 13px; color: var(--text-muted); margin-left: 6px;">(Memuat data...)</span>
            </div>
            <div>
                <input type="text" id="cariBukuInput" class="search-input" placeholder="Cari judul, penulis, kode...">
            </div>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th style="width: 80px;">No</th>
                        <th style="width: 120px;">Kode</th>
                        <th>Judul Buku</th>
                        <th style="width: 220px;">Penulis</th>
                        <th style="width: 90px; text-align: center;">Stok</th>
                        <th style="width: 180px; text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody id="tabelBukuBody">
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 30px; color: var(--text-muted);">
                            Sedang memuat data dari REST API...
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        const API_URL = "{{ url('/api/buku') }}";
        let seluruhBuku = [];

        function tampilkanNotifikasi(pesan, sukses = true) {
            const box = document.getElementById('alertBox');
            box.className = 'alert-box ' + (sukses ? 'success' : 'error');
            box.innerText = pesan;
            window.scrollTo({ top: 0, behavior: 'smooth' });
            setTimeout(() => { box.style.display = 'none'; }, 5000);
        }

        async function muatKatalogBuku() {
            try {
                const res = await fetch(API_URL, {
                    headers: { 'Accept': 'application/json' }
                });
                const json = await res.json();

                if (res.ok && json.status) {
                    seluruhBuku = json.data;
                    renderTabel(seluruhBuku);
                    updateStatistik(seluruhBuku);
                } else {
                    document.getElementById('tabelBukuBody').innerHTML = 
                        `<tr><td colspan="6" style="text-align: center; color: #dc2626; padding: 20px;">Gagal memuat katalog: ${json.pesan}</td></tr>`;
                }
            } catch (err) {
                document.getElementById('tabelBukuBody').innerHTML = 
                    `<tr><td colspan="6" style="text-align: center; color: #dc2626; padding: 20px;">Tidak dapat terhubung ke REST API (${err.message}).</td></tr>`;
            }
        }

        function updateStatistik(bukus) {
            document.getElementById('statJudul').innerHTML = bukus.length + ' <span style="font-size: 14px; font-weight: 500; color: var(--text-muted);">Judul</span>';
            const totalStok = bukus.reduce((sum, b) => sum + parseInt(b.stok || 0), 0);
            document.getElementById('statStok').innerHTML = totalStok + ' <span style="font-size: 14px; font-weight: 500; color: var(--text-muted);">Eksemplar</span>';
            document.getElementById('labelJumlahData').innerText = `(${bukus.length} data ditemukan)`;
        }

        function renderTabel(data) {
            const tbody = document.getElementById('tabelBukuBody');
            if (data.length === 0) {
                tbody.innerHTML = `<tr><td colspan="6" style="text-align: center; padding: 24px; color: var(--text-muted);">Tidak ada data koleksi buku yang cocok.</td></tr>`;
                return;
            }

            let html = '';
            data.forEach((buku, index) => {
                const stokAman = buku.stok > 0;
                html += `
                    <tr>
                        <td style="color: var(--text-muted);">${index + 1}</td>
                        <td><span class="kode-badge">${buku.kode_buku}</span></td>
                        <td><strong style="color: var(--text-main); font-size: 14px;">${buku.judul_buku}</strong></td>
                        <td>${buku.penulis}</td>
                        <td style="text-align: center;">
                            <span class="stok-badge ${stokAman ? 'stok-aman' : 'stok-tipis'}">${buku.stok}</span>
                        </td>
                        <td style="text-align: center;">
                            <button onclick="ujiSimulasiPinjam(${buku.id}, '${buku.judul_buku}')" class="btn-table btn-pinjam">Uji Pinjam</button>
                            <button onclick="hapusBuku(${buku.id}, '${buku.judul_buku}')" class="btn-table btn-hapus">Hapus</button>
                        </td>
                    </tr>
                `;
            });
            tbody.innerHTML = html;
        }

        // 1. POST /api/buku (Tambah Buku)
        document.getElementById('formTambahBuku').addEventListener('submit', async function(e) {
            e.preventDefault();
            const btn = document.getElementById('btnSimpan');
            btn.disabled = true;
            btn.innerText = 'Menyimpan...';

            const payload = {
                kode_buku: document.getElementById('inputKode').value.trim(),
                judul_buku: document.getElementById('inputJudul').value.trim(),
                penulis: document.getElementById('inputPenulis').value.trim(),
                stok: parseInt(document.getElementById('inputStok').value)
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
                    tampilkanNotifikasi(json.pesan, true);
                    this.reset();
                    muatKatalogBuku();
                } else {
                    let errMsg = json.pesan || 'Gagal menyimpan buku.';
                    if (json.errors) {
                        errMsg += ' ' + Object.values(json.errors).flat().join(' ');
                    }
                    tampilkanNotifikasi(errMsg, false);
                }
            } catch (err) {
                tampilkanNotifikasi('Terjadi kesalahan jaringan saat mengirim data ke API.', false);
            } finally {
                btn.disabled = false;
                btn.innerText = '+ Tambah Buku';
            }
        });

        // 2. DELETE /api/buku/{id}
        async function hapusBuku(id, judul) {
            if (!confirm(`Konfirmasi: Hapus buku "${judul}" dari katalog API?`)) return;

            try {
                const res = await fetch(`${API_URL}/${id}`, {
                    method: 'DELETE',
                    headers: { 'Accept': 'application/json' }
                });
                const json = await res.json();

                if (res.ok) {
                    tampilkanNotifikasi(json.pesan, true);
                    muatKatalogBuku();
                } else {
                    tampilkanNotifikasi(json.pesan || 'Gagal menghapus buku.', false);
                }
            } catch (err) {
                tampilkanNotifikasi('Gagal menghapus data dari server.', false);
            }
        }

        // 3. POST /api/buku/{id}/simulasi-pinjam (Uji Error Handling & Exception)
        async function ujiSimulasiPinjam(id, judul) {
            const hari = prompt(`Uji Peminjaman untuk "${judul}".\nMasukkan durasi hari pinjam (Ketik > 14 hari misal 20 hari untuk menguji Exception Handling):`, '7');
            if (hari === null) return;

            try {
                const res = await fetch(`${API_URL}/${id}/simulasi-pinjam`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ hari_pinjam: parseInt(hari) })
                });

                const json = await res.json();
                if (res.ok && json.status) {
                    tampilkanNotifikasi(`[BERHASIL] ${json.pesan} Status: ${json.data.status} untuk masa pinjam ${json.data.hari_pinjam} hari.`, true);
                } else {
                    tampilkanNotifikasi(`[EXCEPTION DITANGKAP] ${json.pesan_error || json.pesan}`, false);
                }
            } catch (err) {
                tampilkanNotifikasi('Gagal menjalankan simulasi pinjam.', false);
            }
        }

        // 4. Live Client Search Filter
        document.getElementById('cariBukuInput').addEventListener('input', function(e) {
            const query = e.target.value.toLowerCase();
            const hasilFilter = seluruhBuku.filter(b => 
                b.kode_buku.toLowerCase().includes(query) || 
                b.judul_buku.toLowerCase().includes(query) || 
                b.penulis.toLowerCase().includes(query)
            );
            renderTabel(hasilFilter);
            document.getElementById('labelJumlahData').innerText = `(${hasilFilter.length} data disaring)`;
        });

        // Muat katalog saat pertama kali halaman terbuka
        muatKatalogBuku();
    </script>
</body>
</html>
