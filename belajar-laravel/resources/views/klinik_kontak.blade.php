<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontak Darurat - Klinik Kampus</title>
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
        .contact-box {
            background-color: #f0fdfa;
            border-left: 4px solid #0d9488;
            padding: 20px;
            border-radius: 6px;
            line-height: 1.8;
            font-size: 14px;
        }
    </style>
</head>
<body>
    @include('partials.tugas_nav', ['tugasAktif' => 'klinik'])

    <div class="container">
        <h1>Kontak & Bantuan Darurat Medis</h1>
        <p style="margin: 0; color: #64748b; font-size: 14px;">Hotline medis cepat tanggap Klinik Kampus</p>

        <nav class="subnav">
            <a href="{{ url('/klinik') }}">Beranda Klinik</a>
            <a href="{{ url('/klinik/layanan') }}">Daftar Poliklinik</a>
            <a href="{{ url('/klinik/kontak') }}">Kontak Darurat</a>
        </nav>

        <div class="contact-box">
            <h3 style="margin-top: 0; color: #0f766e;">Informasi Layanan 24 Jam</h3>
            <div><strong>Lokasi:</strong> Gedung Layanan Terpadu Lt. 1, Kampus Pusat</div>
            <div><strong>Telepon Hotline / UGD:</strong> (021) 741-2566 / Ext. 118</div>
            <div><strong>WhatsApp Ambulance:</strong> 0812-9876-5432</div>
            <div><strong>Jam Operasional:</strong> Senin - Sabtu (08.00 - 20.00 WIB) | Minggu/Libur (UGD Khusus)</div>
        </div>
    </div>
</body>
</html>
