<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Informasi Klinik Kesehatan Kampus</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f0f4f8;
            margin: 0;
            padding: 30px;
            color: #333;
        }
        .container {
            max-width: 800px;
            margin: auto;
            background: #ffffff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        }
        .header {
            border-bottom: 2px solid #e2e8f0;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }
        h1 {
            color: #0d9488;
            margin: 0 0 10px 0;
        }
        nav {
            background-color: #0d9488;
            padding: 12px 20px;
            border-radius: 8px;
            margin-bottom: 25px;
        }
        nav a {
            color: white;
            text-decoration: none;
            margin-right: 20px;
            font-weight: 600;
            font-size: 15px;
        }
        nav a:hover {
            text-decoration: underline;
        }
        .info-card {
            background-color: #f8fafc;
            border-left: 4px solid #0d9488;
            padding: 20px;
            border-radius: 6px;
            line-height: 1.8;
            margin-bottom: 25px;
        }
        .info-card b {
            color: #1e293b;
            display: inline-block;
            width: 160px;
        }
        .feature-box {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 15px;
            margin-top: 20px;
        }
        .feature-item {
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 15px;
            text-align: center;
            background: #fdfdfd;
        }
        .feature-item h3 {
            margin-top: 0;
            color: #0f766e;
        }
        .btn-link {
            display: inline-block;
            background: #0d9488;
            color: white;
            padding: 8px 16px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
            margin-top: 10px;
        }
        .btn-link:hover {
            background: #0f766e;
        }
    </style>
</head>
<body>
    <div class="container">
        <nav>
            <a href="{{ url('/klinik') }}">Beranda Klinik</a>
            <a href="{{ url('/klinik/layanan') }}">Daftar Layanan Poli</a>
            <a href="{{ url('/klinik/kontak') }}">Kontak Darurat</a>
            <a href="{{ url('/klinik/antrean/101') }}">Cek Antrean (Contoh)</a>
        </nav>

        <div class="header">
            <h1>Selamat Datang di {{ $nama_klinik }}</h1>
            <p>Pusat Pelayanan Kesehatan dan Konseling Mahasiswa & Sivitas Akademika Kampus</p>
        </div>

        <div class="info-card">
            <div><b>Nama Klinik</b>: {{ $nama_klinik }}</div>
            <div><b>Jam Operasional</b>: {{ $jam_operasional }}</div>
            <div><b>Kepala Klinik</b>: {{ $kepala_klinik }}</div>
        </div>

        <div class="feature-box">
            <div class="feature-item">
                <h3>Layanan Poliklinik</h3>
                <p>Lihat daftar poli kesehatan yang aktif dan jadwal dokter jaga.</p>
                <a href="{{ url('/klinik/layanan') }}" class="btn-link">Lihat Layanan &raquo;</a>
            </div>
            <div class="feature-item">
                <h3>Kontak Darurat</h3>
                <p>Nomor ambulans 24 jam dan kontak bantuan darurat kampus.</p>
                <a href="{{ url('/klinik/kontak') }}" class="btn-link">Hubungi Kami &raquo;</a>
            </div>
        </div>
    </div>
</body>
</html>
