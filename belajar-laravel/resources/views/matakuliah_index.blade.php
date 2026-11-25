<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $judul_halaman }}</title>
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f6f9;
            margin: 0;
            padding: 30px 15px;
            color: #333;
        }
        .container {
            max-width: 980px;
            width: 100%;
            margin: auto;
            background: #fff;
            padding: 25px 30px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }
        h1 {
            color: #2c3e50;
            margin-top: 0;
            border-bottom: 3px solid #ff2d20;
            padding-bottom: 10px;
            font-size: 24px;
        }
        .info-box {
            background: #eef6ff;
            border-left: 4px solid #3498db;
            padding: 12px 15px;
            margin-bottom: 20px;
            border-radius: 4px;
            font-size: 14px;
        }
        .table-responsive {
            width: 100%;
            overflow-x: auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            padding: 12px 14px;
            border-bottom: 1px solid #e2e8f0;
            vertical-align: middle;
            font-size: 14px;
        }
        th {
            background-color: #2c3e50;
            color: white;
            font-weight: 600;
        }
        .col-center {
            text-align: center;
            white-space: nowrap;
        }
        .col-left {
            text-align: left;
        }
        .col-nowrap {
            white-space: nowrap;
        }
        tr:hover {
            background-color: #f8fafc;
        }
        .badge {
            display: inline-block;
            white-space: nowrap;
            padding: 5px 12px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
            color: white;
            text-align: center;
        }
        .badge-wajib {
            background-color: #27ae60;
        }
        .badge-peminatan {
            background-color: #e67e22;
        }
        .btn-detail {
            display: inline-block;
            white-space: nowrap;
            background-color: #3498db;
            color: white;
            padding: 6px 14px;
            text-decoration: none;
            border-radius: 5px;
            font-size: 13px;
            font-weight: 500;
            text-align: center;
        }
        .btn-detail:hover {
            background-color: #2980b9;
        }
    </style>
</head>
<body>
    @include('partials.latihan_nav', ['modulAktif' => '13', 'nextUrl' => '/login', 'nextLabel' => 'Lanjut ke Modul 14: Autentikasi & Role'])
    <div class="container">
        <h1>{{ $judul_halaman }}</h1>
        <div class="info-box">
            Menampilkan <b>{{ count($data_matkul) }} Mata Kuliah</b> aktif dengan akumulasi total <b>{{ $total_sks }} SKS</b>.
        </div>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th class="col-center" style="width: 50px;">No</th>
                        <th class="col-center" style="width: 85px;">Kode</th>
                        <th class="col-left">Nama Mata Kuliah</th>
                        <th class="col-center" style="width: 95px;">SKS</th>
                        <th class="col-center" style="width: 110px;">Semester</th>
                        <th class="col-center" style="width: 110px;">Kategori</th>
                        <th class="col-center" style="width: 130px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($data_matkul as $item)
                    <tr>
                        <td class="col-center">{{ $loop->iteration }}</td>
                        <td class="col-center"><b>{{ $item['kode'] }}</b></td>
                        <td class="col-left">{{ $item['nama'] }}</td>
                        <td class="col-center">{{ $item['sks'] }} SKS</td>
                        <td class="col-center">Semester {{ $item['semester'] }}</td>
                        <td class="col-center">
                            @if ($item['kategori'] === 'Wajib')
                                <span class="badge badge-wajib">Wajib</span>
                            @else
                                <span class="badge badge-peminatan">Peminatan</span>
                            @endif
                        </td>
                        <td class="col-center">
                            <a href="{{ url('/matakuliah/' . $item['kode']) }}" class="btn-detail">Lihat Silabus</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
