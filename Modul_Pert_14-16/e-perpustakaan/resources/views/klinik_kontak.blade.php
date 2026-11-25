<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontak Darurat - Klinik Kampus</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f0f4f8;
            margin: 0;
            padding: 30px;
            color: #333;
        }
        .container {
            max-width: 700px;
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
            color: #e11d48;
            margin-top: 0;
            border-bottom: 2px solid #fecdd3;
            padding-bottom: 10px;
        }
        .alert-box {
            background-color: #fff1f2;
            border-left: 5px solid #e11d48;
            padding: 20px;
            border-radius: 6px;
            margin: 20px 0;
            line-height: 1.8;
        }
        .contact-row {
            margin-bottom: 12px;
            font-size: 16px;
        }
        .contact-row b {
            display: inline-block;
            width: 220px;
            color: #881337;
        }
        .btn-home {
            display: inline-block;
            background-color: #0d9488;
            color: white;
            padding: 10px 20px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 600;
            margin-top: 15px;
        }
        .btn-home:hover {
            background-color: #0f766e;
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

        <h2>Kontak & Layanan Darurat Medis</h2>
        <p>Jika terjadi keadaan gawat darurat medis di lingkungan kampus, silakan hubungi kontak resmi di bawah ini:</p>

        <div class="alert-box">
            <div class="contact-row">
                <b>Nomor Ambulans Kampus:</b> <span>0812-3456-7890 / (021) 741-2345</span>
            </div>
            <div class="contact-row">
                <b>Call Center IGD 24 Jam:</b> <span>118 / 119</span>
            </div>
            <div class="contact-row">
                <b>Alamat Email Resmi Klinik:</b> <span>klinik.kesehatan@univ-kampus.ac.id</span>
            </div>
            <div class="contact-row">
                <b>Lokasi Posko Medis:</b> <span>Gedung Pelayanan Mahasiswa Terpadu, Lantai 1</span>
            </div>
        </div>

        <a href="{{ url('/klinik') }}" class="btn-home">&laquo; Kembali ke Halaman Utama Klinik</a>
    </div>
</body>
</html>
