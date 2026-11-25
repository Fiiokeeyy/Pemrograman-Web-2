<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Informasi Klinik Kesehatan Kampus</title>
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
        .header {
            border-bottom: 1px solid #e2e8f0;
            padding-bottom: 16px;
            margin-bottom: 20px;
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
            margin-bottom: 24px;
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
        .info-card {
            background-color: #f0fdfa;
            border-left: 4px solid #0d9488;
            padding: 16px 20px;
            border-radius: 6px;
            margin-bottom: 24px;
            font-size: 14px;
        }
        .antrean-box {
            border: 1px solid #ccfbf1;
            background: #f0fdfa;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
            margin-top: 24px;
        }
        .btn-antrean {
            display: inline-block;
            background-color: #0f766e;
            color: white;
            padding: 9px 18px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 600;
            font-size: 13px;
            margin-top: 10px;
        }
        .btn-antrean:hover {
            background-color: #115e59;
        }
    </style>
</head>
<body>
    @include('partials.tugas_nav', ['tugasAktif' => 'klinik'])

    <div class="container">
        <div class="header">
            <h1>KLINIK PRATAMA SEHAT KAMPUS</h1>
            <p style="margin: 0; color: #64748b; font-size: 14px;">Pusat Layanan Kesehatan Mahasiswa, Dosen, dan Civitas Academica</p>
        </div>

        <nav class="subnav">
            <a href="{{ url('/klinik') }}">Beranda Klinik</a>
            <a href="{{ url('/klinik/layanan') }}">Daftar Poliklinik</a>
            <a href="{{ url('/klinik/kontak') }}">Kontak Darurat</a>
        </nav>

        <div class="info-card">
            <h3 style="margin-top: 0; color: #0f766e; font-size: 16px;">Selamat Datang di Portal Rawat Jalan Kampus</h3>
            <p style="margin: 0; line-height: 1.6;">
                Klinik Kampus melayani pertolongan pertama, pemeriksaan kesehatan rutin, konsultasi dokter umum & gigi, serta layanan apotek mini secara gratis untuk mahasiswa aktif.
            </p>
        </div>

        <div class="antrean-box">
            <h3 style="margin-top: 0; color: #115e59; font-size: 16px;">Ambil Antrean Pasien Online</h3>
            <p style="color: #475569; font-size: 14px;">Klik tombol di bawah untuk simulasi cetak nomor antrean pasien secara dinamis.</p>
            <a href="{{ url('/klinik/antrean/12') }}" class="btn-antrean">Cetak Nomor Antrean Pasien #12 &raquo;</a>
        </div>
    </div>
</body>
</html>
