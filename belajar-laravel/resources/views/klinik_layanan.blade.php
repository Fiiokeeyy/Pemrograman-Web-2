<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Layanan Poliklinik - Klinik Kampus</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            background-color: #f8fafc;
            margin: 0;
            padding: 0;
            color: #0f172a;
        }
        .container {
            max-width: 860px;
            margin: 32px auto;
            background: #ffffff;
            padding: 32px;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
        }
        h1 {
            color: #0f766e;
            margin: 0 0 6px 0;
            font-size: 22px;
            font-weight: 700;
        }
        nav.subnav {
            background-color: #0f766e;
            padding: 10px 18px;
            border-radius: 6px;
            margin: 20px 0 24px 0;
        }
        nav.subnav a {
            color: white;
            text-decoration: none;
            margin-right: 18px;
            font-weight: 600;
            font-size: 13px;
        }
        nav.subnav a:hover {
            text-decoration: underline;
        }
        .service-list {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            margin-top: 20px;
        }
        .service-card {
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 18px;
            background: #f8fafc;
        }
        .service-card h3 {
            margin: 0 0 8px 0;
            color: #0f766e;
            font-size: 16px;
        }
        .service-card p {
            font-size: 13px;
            color: #475569;
            margin: 0 0 12px 0;
        }
        .btn-detail {
            display: inline-block;
            background-color: #0d9488;
            color: white;
            padding: 6px 12px;
            border-radius: 4px;
            text-decoration: none;
            font-size: 12px;
            font-weight: 600;
        }
        .btn-detail:hover {
            background-color: #0f766e;
        }
    </style>
</head>
<body>
    @include('partials.tugas_nav', ['tugasAktif' => 'klinik'])

    <div class="container">
        <h1>Layanan Poliklinik Rawat Jalan</h1>
        <p style="margin: 0; color: #64748b; font-size: 14px;">Pilih unit poli untuk melihat informasi jam praktik dokter</p>

        <nav class="subnav">
            <a href="{{ url('/klinik') }}">Beranda Klinik</a>
            <a href="{{ url('/klinik/layanan') }}">Daftar Poliklinik</a>
            <a href="{{ url('/klinik/kontak') }}">Kontak Darurat</a>
        </nav>

        <div class="service-list">
            <div class="service-card">
                <h3>Poli Umum</h3>
                <p>Konsultasi medis dasar, keluhan flu, demam, dan pemeriksaan kesehatan fisik umum.</p>
                <a href="{{ url('/klinik/poli/Umum') }}" class="btn-detail">Lihat Jadwal Poli Umum &raquo;</a>
            </div>
            <div class="service-card">
                <h3>Poli Gigi & Mulut</h3>
                <p>Pemeriksaan karang gigi, penambalan, pencabutan ringan, dan konsultasi kesehatan mulut.</p>
                <a href="{{ url('/klinik/poli/Gigi') }}" class="btn-detail">Lihat Jadwal Poli Gigi &raquo;</a>
            </div>
            <div class="service-card">
                <h3>Poli Konseling Psikologi</h3>
                <p>Layanan konsultasi kesehatan mental dan konseling akademik bagi mahasiswa.</p>
                <a href="{{ url('/klinik/poli/Psikologi') }}" class="btn-detail">Lihat Jadwal Poli Psikologi &raquo;</a>
            </div>
            <div class="service-card">
                <h3>Unit Gawat Darurat (UGD)</h3>
                <p>Pertolongan pertama pada kecelakaan di area kampus, luka ringan, dan tindakan darurat.</p>
                <a href="{{ url('/klinik/poli/UGD') }}" class="btn-detail">Lihat Jadwal UGD &raquo;</a>
            </div>
        </div>
    </div>
</body>
</html>
