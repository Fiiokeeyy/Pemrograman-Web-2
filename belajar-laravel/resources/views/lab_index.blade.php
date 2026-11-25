<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $judul_halaman }} - Sistem Inventaris Lab</title>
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

        .toolbar {
            background-color: var(--bg-surface);
            border: 1px solid var(--border);
            border-radius: 8px 8px 0 0;
            padding: 16px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            border-bottom: 1px solid var(--border);
        }

        .filter-group {
            display: flex;
            gap: 8px;
            align-items: center;
        }

        .filter-btn {
            padding: 6px 14px;
            font-size: 13px;
            font-weight: 600;
            border-radius: 6px;
            text-decoration: none;
            color: var(--text-secondary);
            background-color: var(--bg-page);
            border: 1px solid var(--border);
            transition: all 0.15s ease;
        }

        .filter-btn:hover {
            color: var(--text-main);
            border-color: var(--border-hover);
        }

        .filter-btn.active {
            background-color: var(--primary);
            color: #ffffff;
            border-color: var(--primary);
        }

        .search-box input {
            padding: 8px 14px;
            font-family: inherit;
            font-size: 13px;
            border: 1px solid var(--border);
            border-radius: 6px;
            width: 320px;
            max-width: 100%;
            outline: none;
            transition: border-color 0.15s ease;
        }

        .search-box input:focus {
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
            padding: 12px 16px;
            font-weight: 600;
            color: var(--text-secondary);
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            border-bottom: 1px solid var(--border);
            vertical-align: middle;
        }

        td {
            padding: 14px 16px;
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
            padding: 4px 10px;
            border-radius: 4px;
            color: var(--text-main);
            display: inline-block;
            white-space: nowrap;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            white-space: nowrap;
            gap: 6px;
            padding: 4px 10px;
            border-radius: 4px;
            font-size: 12px;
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

        .status-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
        }

        .status-tersedia .status-dot {
            background-color: var(--success-text);
        }

        .status-maintenance .status-dot {
            background-color: var(--warning-text);
        }

        .btn-action {
            display: inline-block;
            white-space: nowrap;
            padding: 6px 14px;
            font-size: 12px;
            font-weight: 600;
            color: var(--primary);
            background-color: #eff6ff;
            border: 1px solid #bfdbfe;
            border-radius: 4px;
            text-decoration: none;
            transition: all 0.15s ease;
        }

        .btn-action:hover {
            background-color: var(--primary);
            color: #ffffff;
            border-color: var(--primary);
        }

        @media (max-width: 768px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }
            .toolbar {
                flex-direction: column;
                align-items: stretch;
            }
            .search-box input {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    @include('partials.tugas_nav', ['tugasAktif' => 'lab'])

    <div class="container">
        <div class="page-header">
            <div class="page-title">
                <h1>{{ $judul_halaman }}</h1>
                <p>Implementasi Laravel Model & Controller (MVC) - Tugas Mandiri Pertemuan 13</p>
            </div>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-label">Total Ruang Lab</div>
                <div class="stat-val">{{ count($daftar_lab) }} <span style="font-size: 14px; font-weight: 500; color: var(--text-muted);">Ruangan</span></div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Total Kapasitas PC</div>
                <div class="stat-val">{{ $total_pc }} <span style="font-size: 14px; font-weight: 500; color: var(--text-muted);">Unit Aktif</span></div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Filter Status Aktif</div>
                <div class="stat-val" style="color: var(--primary);">{{ $filter_aktif }}</div>
            </div>
        </div>

        <div class="toolbar">
            <div class="filter-group">
                <span style="font-size: 13px; font-weight: 600; color: var(--text-muted); margin-right: 4px;">Filter:</span>
                <a href="{{ url('/laboratorium') }}" class="filter-btn {{ $filter_aktif == 'Semua' ? 'active' : '' }}">Semua</a>
                <a href="{{ url('/laboratorium/status/tersedia') }}" class="filter-btn {{ $filter_aktif == 'Tersedia' ? 'active' : '' }}">Tersedia</a>
                <a href="{{ url('/laboratorium/status/maintenance') }}" class="filter-btn {{ str_contains(strtolower($filter_aktif), 'maintenance') ? 'active' : '' }}">Sedang Maintenance</a>
            </div>
            <div class="search-box">
                <input type="text" id="liveSearchInput" placeholder="Cari nama lab atau penanggung jawab..." onkeyup="filterTabelLab()">
            </div>
        </div>

        <div class="table-wrapper">
            <table id="tabelLaboratorium">
                <thead>
                    <tr>
                        <th style="width: 105px; white-space: nowrap;">Kode</th>
                        <th>Nama Laboratorium</th>
                        <th style="width: 220px;">Penanggung Jawab</th>
                        <th style="width: 105px; text-align: center; white-space: nowrap;">Kapasitas</th>
                        <th style="width: 150px; white-space: nowrap;">Status</th>
                        <th style="width: 110px; text-align: center; white-space: nowrap;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($daftar_lab as $lab)
                    <tr>
                        <td style="white-space: nowrap;">
                            <span class="kode-badge">{{ $lab['kode_lab'] }}</span>
                        </td>
                        <td>
                            <strong style="color: var(--text-main); font-size: 14px;">{{ $lab['nama_lab'] }}</strong>
                        </td>
                        <td>{{ $lab['penanggung_jawab'] }}</td>
                        <td style="text-align: center; white-space: nowrap;">
                            <b>{{ $lab['kapasitas_pc'] }}</b> <span style="color: var(--text-muted); font-size: 11px;">PC</span>
                        </td>
                        <td style="white-space: nowrap;">
                            @if(strtolower($lab['status']) == 'tersedia')
                                <span class="status-badge status-tersedia">
                                    <span class="status-dot"></span>
                                    Tersedia
                                </span>
                            @else
                                <span class="status-badge status-maintenance">
                                    <span class="status-dot"></span>
                                    Maintenance
                                </span>
                            @endif
                        </td>
                        <td style="text-align: center; white-space: nowrap;">
                            <a href="{{ url('/laboratorium/detail/' . $lab['kode_lab']) }}" class="btn-action">Detail &rarr;</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 30px; color: var(--text-muted);">
                            Tidak ada data laboratorium untuk kriteria filter ini.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script>
        function filterTabelLab() {
            const input = document.getElementById("liveSearchInput");
            const filter = input.value.toLowerCase();
            const table = document.getElementById("tabelLaboratorium");
            const tr = table.getElementsByTagName("tr");

            for (let i = 1; i < tr.length; i++) {
                const tdNama = tr[i].getElementsByTagName("td")[1];
                const tdPJ = tr[i].getElementsByTagName("td")[2];
                if (tdNama || tdPJ) {
                    const txtNama = tdNama ? (tdNama.textContent || tdNama.innerText) : "";
                    const txtPJ = tdPJ ? (tdPJ.textContent || tdPJ.innerText) : "";
                    if (txtNama.toLowerCase().indexOf(filter) > -1 || txtPJ.toLowerCase().indexOf(filter) > -1) {
                        tr[i].style.display = "";
                    } else {
                        tr[i].style.display = "none";
                    }
                }
            }
        }
    </script>
</body>
</html>
