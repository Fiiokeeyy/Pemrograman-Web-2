<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Layanan Poli - Klinik Kampus</title>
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
        h2 {
            color: #0d9488;
            margin-top: 0;
            border-bottom: 2px solid #e2e8f0;
            padding-bottom: 10px;
        }
        .poli-list {
            list-style: none;
            padding: 0;
            margin: 20px 0;
        }
        .poli-item {
            border: 1px solid #e2e8f0;
            background: #f8fafc;
            border-radius: 8px;
            padding: 18px 20px;
            margin-bottom: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: all 0.2s ease;
        }
        .poli-item:hover {
            border-color: #0d9488;
            background: #f0fdfa;
        }
        .poli-info h3 {
            margin: 0 0 5px 0;
            color: #1e293b;
        }
        .poli-info p {
            margin: 0;
            color: #64748b;
            font-size: 14px;
        }
        .btn-detail {
            background-color: #0d9488;
            color: white;
            padding: 8px 16px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
        }
        .btn-detail:hover {
            background-color: #0f766e;
        }
        .btn-back {
            display: inline-block;
            margin-top: 20px;
            background: #64748b;
            color: white;
            padding: 8px 16px;
            text-decoration: none;
            border-radius: 6px;
            font-size: 14px;
        }
        .btn-back:hover {
            background: #475569;
        }
    </style>
</head>
<body>
    <div class="container">
        <nav>
            <a href="{{ url('/klinik') }}">Beranda Klinik</a>
            <a href="{{ url('/klinik/layanan') }}">Daftar Layanan Poli</a>
            <a href="{{ url('/klinik/kontak') }}">Kontak Darurat</a>
            <a href="{{ url('/klinik/antrean/101') }}">Cek Antrean</a>
        </nav>

        <h2>Daftar Layanan Poliklinik Kampus</h2>
        <p>Silakan pilih poliklinik di bawah untuk melihat jadwal dokter dan informasi layanan secara dinamis:</p>

        <ul class="poli-list">
            <li class="poli-item">
                <div class="poli-info">
                    <h3>Poli Umum</h3>
                    <p>Pemeriksaan kesehatan umum, surat keterangan sehat, dan pengobatan primer.</p>
                </div>
                <a href="{{ url('/klinik/poli/Umum') }}" class="btn-detail">Lihat Jadwal &raquo;</a>
            </li>
            <li class="poli-item">
                <div class="poli-info">
                    <h3>Poli Gigi</h3>
                    <p>Perawatan kesehatan gigi dan mulut, pembersihan karang gigi, dan penambalan.</p>
                </div>
                <a href="{{ url('/klinik/poli/Gigi') }}" class="btn-detail">Lihat Jadwal &raquo;</a>
            </li>
            <li class="poli-item">
                <div class="poli-info">
                    <h3>Poli Konseling Mahasiswa</h3>
                    <p>Layanan konsultasi kesehatan mental, psikologis, dan manajemen stres akademik.</p>
                </div>
                <a href="{{ url('/klinik/poli/Konseling-Mahasiswa') }}" class="btn-detail">Lihat Jadwal &raquo;</a>
            </li>
            <li class="poli-item">
                <div class="poli-info">
                    <h3>Poli Umum (Uji Parameter Kosong / Default)</h3>
                    <p>Uji coba rute parameter opsional tanpa menyertakan nama poli pada URL.</p>
                </div>
                <a href="{{ url('/klinik/poli') }}" class="btn-detail">Uji Parameter Default &raquo;</a>
            </li>
        </ul>

        <a href="{{ url('/klinik') }}" class="btn-back">&laquo; Kembali ke Beranda Klinik</a>
    </div>
</body>
</html>
