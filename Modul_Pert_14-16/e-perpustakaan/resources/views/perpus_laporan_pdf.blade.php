<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Resmi Inventaris Koleksi Perpustakaan</title>
    <style>
        body {
            font-family: DejaVu Sans, Arial, sans-serif;
            font-size: 11px;
            color: #1e293b;
            line-height: 1.4;
        }
        .kop-surat {
            text-align: center;
            border-bottom: 3px double #0f172a;
            padding-bottom: 10px;
            margin-bottom: 18px;
        }
        .kop-surat h2 {
            margin: 0;
            font-size: 16px;
            text-transform: uppercase;
            color: #0f172a;
        }
        .kop-surat h4 {
            margin: 4px 0;
            font-size: 12px;
            font-weight: normal;
            color: #334155;
        }
        .kop-surat p {
            margin: 2px 0 0 0;
            font-size: 9px;
            color: #64748b;
        }
        .meta-table {
            width: 100%;
            margin-bottom: 14px;
            border-collapse: collapse;
        }
        .meta-table td {
            padding: 3px 0;
            border: none;
            font-size: 11px;
        }
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
        }
        .data-table th,
        .data-table td {
            border: 1px solid #334155;
            padding: 7px 8px;
            text-align: left;
        }
        .data-table th {
            background-color: #1e3a8a;
            color: #ffffff;
            text-align: center;
            font-size: 10px;
            text-transform: uppercase;
        }
        .text-center {
            text-align: center;
        }
        .total-row {
            background-color: #f1f5f9;
            font-weight: bold;
        }
        .ttd-table {
            width: 100%;
            margin-top: 38px;
            border-collapse: collapse;
        }
        .ttd-table td {
            border: none;
            text-align: center;
            width: 50%;
            vertical-align: top;
            font-size: 11px;
        }
        .ruang-ttd {
            height: 60px;
        }
    </style>
</head>
<body>
    <div class="kop-surat">
        <h2>UPT Perpustakaan Universitas</h2>
        <h4>Laporan Resmi Inventaris &amp; Ketersediaan Koleksi Pustaka</h4>
        <p>Jl. Surya Kencana No. 1, Pamulang, Tangerang Selatan | Email: perpustakaan@kampus.ac.id</p>
    </div>

    <table class="meta-table">
        <tr>
            <td style="width: 18%;"><b>Filter Status</b></td>
            <td style="width: 32%;">: {{ $status_aktif }}</td>
            <td style="width: 18%;"><b>Tanggal Cetak</b></td>
            <td style="width: 32%;">: {{ $tanggal_cetak }}</td>
        </tr>
        <tr>
            <td><b>Total Judul</b></td>
            <td>: {{ $rekap['total_judul'] }} Judul Buku</td>
            <td><b>Status Dokumen</b></td>
            <td>: Arsip Resmi Sistem Perpustakaan</td>
        </tr>
    </table>

    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 6%;">No</th>
                <th style="width: 14%;">Kode</th>
                <th style="width: 36%;">Judul Buku</th>
                <th style="width: 22%;">Penulis</th>
                <th style="width: 10%;">Stok</th>
                <th style="width: 12%;">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($daftar_buku as $buku)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td class="text-center">{{ $buku->kode_buku }}</td>
                    <td>{{ $buku->judul_buku }}</td>
                    <td>{{ $buku->penulis }}</td>
                    <td class="text-center">{{ $buku->stok }}</td>
                    <td class="text-center">
                        {{ $buku->stok > 0 ? ($buku->stok <= 5 ? 'Menipis' : 'Tersedia') : 'Habis' }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">Tidak ada data koleksi buku untuk filter ini.</td>
                </tr>
            @endforelse
            <tr class="total-row">
                <td colspan="4" style="text-align: right;">TOTAL REKAPITULASI ({{ $rekap['total_judul'] }} Judul)</td>
                <td class="text-center">{{ $rekap['total_stok'] }}</td>
                <td class="text-center">Eksemplar</td>
            </tr>
        </tbody>
    </table>

    <table class="ttd-table">
        <tr>
            <td>
                Mengetahui,<br>
                <b>Kepala UPT Perpustakaan</b>
                <div class="ruang-ttd"></div>
                <u><b>( ........................................ )</b></u>
            </td>
            <td>
                Tangerang Selatan, {{ $tanggal_cetak }}<br>
                <b>Pustakawan Utama</b>
                <div class="ruang-ttd"></div>
                <u><b>( ........................................ )</b></u>
            </td>
        </tr>
    </table>
</body>
</html>
