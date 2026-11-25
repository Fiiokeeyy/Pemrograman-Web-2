<?php
session_start();
if (!isset($_SESSION['pendaftar'])) {
    $_SESSION['pendaftar'] = [];
    $_SESSION['batas'] = 0;
}
if (isset($_POST['reset'])) {
    session_destroy();
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

$notif = "";

if (isset($_POST['simpan'])) {
    if (!empty($_POST['jml_input'])) {
        $_SESSION['batas'] = (int) $_POST['jml_input'];
    }

    if ($_SESSION['batas'] <= 0) {
        $notif = "Isi Jumlah Input Data terlebih dahulu!";
    } elseif (count($_SESSION['pendaftar']) >= $_SESSION['batas']) {
        $notif = "Data sudah penuh sesuai Jumlah Input Data!";
    } else {
        $kode = strtoupper(trim($_POST['kode']));

        // 1. Ambil Tempat Tes & Gelombang dari 2 karakter awal
        $huruf_gedung = substr($kode, 0, 1);
        $gelombang    = substr($kode, 1, 1);

        if ($huruf_gedung == "A") {
            $gedung = "Gedung A";
        } elseif ($huruf_gedung == "B") {
            $gedung = "Gedung B";
        } elseif ($huruf_gedung == "V") {
            $gedung = "Viktor";
        } else {
            $gedung = "-";
        }
        $tempat_tes = $gedung . " - Gelombang " . $gelombang;

        $pecah = explode("-", $kode);
        $angka_bulan = (int) end($pecah);
        $daftar_bulan = [
            "", "Januari", "Februari", "Maret", "April", "Mei", "Juni",
            "Juli", "Agustus", "September", "Oktober", "November", "Desember"
        ];
        $bln_tes = isset($daftar_bulan[$angka_bulan]) ? $daftar_bulan[$angka_bulan] : "-";
        $mat  = (float) $_POST['mat'];
        $ing  = (float) $_POST['ing'];
        $umum = (float) $_POST['umum'];
        $rata = round(($mat + $ing + $umum) / 3, 2);

        if ($rata >= 70) {
            $ket = "Lulus";
        } elseif ($rata >= 60) {
            $ket = "Cadangan";
        } else {
            $ket = "Tidak Lulus";
        }

        $_SESSION['pendaftar'][] = [
            'kode'   => $kode,
            'nama'   => $_POST['nama'],
            'tmp'    => $_POST['tmp_lahir'],
            'jk'     => $_POST['jk'],
            'tgl'    => date("d-m-Y", strtotime($_POST['tgl_lahir'])),
            'ortu'   => $_POST['ortu'],
            'tempat' => $tempat_tes,
            'bulan'  => $bln_tes,
            'mat'    => $mat,
            'ing'    => $ing,
            'umum'   => $umum,
            'rata'   => $rata,
            'ket'    => $ket
        ];

        $notif = "Data berhasil disimpan!";
    }
}
?>
<html>
<head>
    <title>Input Pendaftaran Mahasiswa Baru</title>
</head>
<body>

<h4>INPUT PENDAFTARAN</h4>
<?php if ($notif != "") echo "<p style='color:blue;'><b>$notif</b></p>"; ?>

<form method="POST" action="">
    <table>
        <tr>
            <td>JUMLAH INPUT DATA</td>
            <td>: <input type="number" name="jml_input" min="1" value="<?= $_SESSION['batas'] ?: '' ?>"></td>
        </tr>
        <tr><td colspan="2">&nbsp;</td></tr>
        <tr>
            <td>KODE PENDAFTARAN</td>
            <td>: <input type="text" name="kode" placeholder="Contoh: A2-101-9" required></td>
        </tr>
        <tr>
            <td>NAMA PENDAFTAR</td>
            <td>: <input type="text" name="nama" required></td>
        </tr>
        <tr>
            <td>JENIS KELAMIN</td>
            <td>: 
                <input type="radio" name="jk" value="L" required> Laki-Laki
                <input type="radio" name="jk" value="P"> Perempuan
            </td>
        </tr>
        <tr>
            <td>TTL</td>
            <td>: 
                <input type="text" name="tmp_lahir" placeholder="Tempat Lahir" required>
                <input type="date" name="tgl_lahir" required>
            </td>
        </tr>
        <tr>
            <td>ASAL SEKOLAH</td>
            <td>: <input type="text" name="sekolah" required></td>
        </tr>
        <tr>
            <td>PEKERJAAN ORTU</td>
            <td>: 
                <select name="ortu" required>
                    <option value="">PILIH PEKERJAAN</option>
                    <option value="PNS">PNS</option>
                    <option value="TNI/POLRI">TNI/POLRI</option>
                    <option value="Karyawan Swasta">Karyawan Swasta</option>
                    <option value="Wiraswasta">Wiraswasta</option>
                    <option value="Lainnya">Lainnya</option>
                </select>
            </td>
        </tr>
        <tr>
            <td colspan="2"><b>NILAI TES</b></td>
        </tr>
        <tr>
            <td>MATEMATIKA</td>
            <td>: <input type="number" name="mat" min="0" max="100" required></td>
        </tr>
        <tr>
            <td>BHS. INGGRIS</td>
            <td>: <input type="number" name="ing" min="0" max="100" required></td>
        </tr>
        <tr>
            <td>P. UMUM</td>
            <td>: <input type="number" name="umum" min="0" max="100" required></td>
        </tr>
        <tr>
            <td colspan="2">
                <input type="submit" name="simpan" value="SIMPAN">
                <input type="submit" name="reset" value="RESET" formnovalidate>
            </td>
        </tr>
    </table>
</form>

<h4>TABEL DATA</h4>
<table border="1" cellspacing="0" cellpadding="5" width="100%">
    <tr bgcolor="#dddddd">
        <th>Kode Pendf.</th>
        <th>Nama Pendf.</th>
        <th>Tmp. Lahir</th>
        <th>JK</th>
        <th>Tgl. Lahir</th>
        <th>Pek. Ortu</th>
        <th>Tempat Tes</th>
        <th>Bln. Tes</th>
        <th>MAT</th>
        <th>INGG</th>
        <th>UMUM</th>
        <th>N. RATA</th>
        <th>KETERANGAN</th>
    </tr>
    <?php
    $jml_pendaftar = count($_SESSION['pendaftar']);
    $jml_lulus     = 0;
    $jml_tdk_lulus = 0;

    if ($jml_pendaftar == 0) {
        echo "<tr><td colspan='13' align='center'>Belum ada data pendaftar</td></tr>";
    } else {
        foreach ($_SESSION['pendaftar'] as $row) {
            if ($row['ket'] == "Lulus") {
                $jml_lulus++;
            } else {
                $jml_tdk_lulus++;
            }
            ?>
            <tr align="center">
                <td><?= $row['kode'] ?></td>
                <td><?= $row['nama'] ?></td>
                <td><?= $row['tmp'] ?></td>
                <td><?= $row['jk'] ?></td>
                <td><?= $row['tgl'] ?></td>
                <td><?= $row['ortu'] ?></td>
                <td><?= $row['tempat'] ?></td>
                <td><?= $row['bulan'] ?></td>
                <td><?= $row['mat'] ?></td>
                <td><?= $row['ing'] ?></td>
                <td><?= $row['umum'] ?></td>
                <td><?= $row['rata'] ?></td>
                <td><b><?= $row['ket'] ?></b></td>
            </tr>
            <?php
        }
    }
    ?>
    <tr>
        <td colspan="12" align="right"><b>JUMLAH PENDAFTAR</b></td>
        <td align="center"><?= $jml_pendaftar ?></td>
    </tr>
    <tr>
        <td colspan="12" align="right"><b>JUMLAH PESERTA LULUS</b></td>
        <td align="center"><?= $jml_lulus ?></td>
    </tr>
    <tr>
        <td colspan="12" align="right"><b>JUMLAH TIDAK PESERTA LULUS</b></td>
        <td align="center"><?= $jml_tdk_lulus ?></td>
    </tr>
</table>

</body>
</html>