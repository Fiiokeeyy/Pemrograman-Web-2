<html>
<head><title>Soal 2 - Nilai Akademik</title></head>
<body>
    <h3>Form Input Nilai Mahasiswa</h3>
    <form method="post" action="">
        Nama Matakuliah: <input type="text" name="matkul"><br>
        Nama Mahasiswa: <input type="text" name="nama"><br>
        NIM: <input type="text" name="nim"><br>
        Jumlah Kehadiran: <input type="text" name="hadir"><br>
        Nilai Tugas: <input type="text" name="tugas"><br>
        Nilai UTS: <input type="text" name="uts"><br>
        Nilai UAS: <input type="text" name="uas"><br><br>
        <input type="submit" name="hitung" value="Hitung Nilai">
    </form>

    <?php
    if (isset($_POST['hitung'])) {
        $matkul = $_POST['matkul'];
        $nama = $_POST['nama'];
        $nim = $_POST['nim'];
        $hadir = intval($_POST['hadir']);
        $tugas = floatval($_POST['tugas']);
        $uts = floatval($_POST['uts']);
        $uas = floatval($_POST['uas']);

        // Menghitung Nilai Kehadiran (maksimal 18 pertemuan)
        $nilai_hadir = ($hadir / 18) * 100;
        
        // Menghitung Nilai Akhir
        $nilai_akhir = ($nilai_hadir * 0.10) + ($tugas * 0.20) + ($uts * 0.30) + ($uas * 0.40);

        // Menentukan Grade
        if ($nilai_akhir >= 80) {
            $grade = "A";
        } elseif ($nilai_akhir >= 70) {
            $grade = "B";
        } elseif ($nilai_akhir >= 60) {
            $grade = "C";
        } elseif ($nilai_akhir >= 50) {
            $grade = "D";
        } else {
            $grade = "E";
        }

        // Menentukan Keterangan
        if ($nilai_akhir > 65) {
            $keterangan = "Lulus";
        } else {
            $keterangan = "Tidak Lulus";
        }

        // Menampilkan Output
        echo "<hr>";
        echo "<h4>NILAI AKADEMIK</h4>";
        echo "Mata Kuliah : $matkul <br>";
        echo "Nama : $nama <br>";
        echo "NIM : $nim <br><br>";
        echo "Jumlah Kehadiran : $hadir <br>";
        echo "Nilai Kehadiran : " . round($nilai_hadir, 2) . "<br>";
        echo "Nilai Tugas : $tugas <br>";
        echo "Nilai UTS : $uts <br>";
        echo "Nilai UAS : $uas <br>";
        echo "Nilai Akhir : " . round($nilai_akhir, 2) . "<br>";
        echo "Grade : $grade <br>";
        echo "Keterangan : $keterangan <br>";
    }
    ?>
</body>
</html>