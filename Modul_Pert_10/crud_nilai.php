<?php
// Memanggil file koneksi
require 'koneksi.php';

// Membuat tabel jika belum ada
$buat_tabel = "CREATE TABLE IF NOT EXISTS tblnilai (
    nim varchar(12) PRIMARY KEY,
    nama_mhs varchar(30),
    matakuliah varchar(20),
    uts float(5,2),
    uas float(5,2),
    tugas float(5,2),
    jmlhadir int(2),
    nilai_akhir float(5,2),
    grade varchar(2)
)";
mysqli_query($koneksi, $buat_tabel);

// Proses Hapus Data
if (isset($_GET['hapus'])) {
    $nim_hapus = $_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM tblnilai WHERE nim='$nim_hapus'");
    header("Location: crud_nilai.php"); 
    exit;
}

// Proses Simpan/Update Data
if (isset($_POST['simpan'])) {
    $nim = $_POST['nim'];
    $nama = $_POST['nama_mhs'];
    $matkul = $_POST['matakuliah'];
    $hadir = intval($_POST['jmlhadir']);
    $tugas = floatval($_POST['tugas']);
    $uts = floatval($_POST['uts']);
    $uas = floatval($_POST['uas']);
    $mode = $_POST['mode']; 

    // Kalkulasi nilai
    $nilai_hadir = ($hadir / 21) * 100;
    $nilai_akhir = ($nilai_hadir * 0.10) + ($tugas * 0.20) + ($uts * 0.30) + ($uas * 0.40);

    // Penentuan Grade
    if ($nilai_akhir >= 80) { $grade = "A"; }
    elseif ($nilai_akhir >= 70) { $grade = "B"; }
    elseif ($nilai_akhir >= 60) { $grade = "C"; }
    elseif ($nilai_akhir >= 50) { $grade = "D"; }
    else { $grade = "E"; }

    if ($mode == "edit") {
        $query = "UPDATE tblnilai SET 
                    nama_mhs='$nama', matakuliah='$matkul', uts='$uts', uas='$uas', 
                    tugas='$tugas', jmlhadir='$hadir', nilai_akhir='$nilai_akhir', grade='$grade' 
                  WHERE nim='$nim'";
        mysqli_query($koneksi, $query);
    } else {
        $query = "INSERT INTO tblnilai (nim, nama_mhs, matakuliah, uts, uas, tugas, jmlhadir, nilai_akhir, grade) 
                  VALUES ('$nim', '$nama', '$matkul', '$uts', '$uas', '$tugas', '$hadir', '$nilai_akhir', '$grade')";
        mysqli_query($koneksi, $query);
    }
    header("Location: crud_nilai.php");
    exit;
}

// Persiapan Form Edit
$nim_val = ""; $nama_val = ""; $matkul_val = ""; $hadir_val = "";
$tugas_val = ""; $uts_val = ""; $uas_val = ""; $mode_val = "tambah";

if (isset($_GET['edit'])) {
    $nim_edit = $_GET['edit'];
    $result_edit = mysqli_query($koneksi, "SELECT * FROM tblnilai WHERE nim='$nim_edit'");
    if ($row_edit = mysqli_fetch_array($result_edit)) {
        $nim_val = $row_edit['nim'];
        $nama_val = $row_edit['nama_mhs'];
        $matkul_val = $row_edit['matakuliah'];
        $hadir_val = $row_edit['jmlhadir'];
        $tugas_val = $row_edit['tugas'];
        $uts_val = $row_edit['uts'];
        $uas_val = $row_edit['uas'];
        $mode_val = "edit";
    }
}

// Logika Sortir
$kolom = isset($_GET['kolom']) ? $_GET['kolom'] : 'nilai_akhir';
$urutan = isset($_GET['urutan']) ? $_GET['urutan'] : 'DESC';
$urutan_baru = ($urutan == 'ASC') ? 'DESC' : 'ASC';
?>

<!DOCTYPE html>
<html>
<head>
    <title>CRUD Data Nilai Mahasiswa</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        a { text-decoration: none; color: #0066cc; }
        a:hover { text-decoration: underline; }
        .form-container { background-color: #f9f9f9; padding: 15px; border: 1px solid #ccc; width: 400px; margin-bottom: 20px;}
        input[type="text"], input[type="number"] { width: 90%; padding: 5px; margin-bottom: 10px; }
    </style>
</head>
<body>

    <h2>Aplikasi Pengelolaan Nilai Mahasiswa (CRUD & Sortir)</h2>

    <div class="form-container">
        <h3><?= ($mode_val == "edit") ? "Edit Data Nilai" : "Tambah Data Nilai" ?></h3>
        <form method="post" action="">
            <input type="hidden" name="mode" value="<?= $mode_val ?>">
            
            <label>NIM (Maks 12 Karakter):</label>
            <input type="text" name="nim" maxlength="12" value="<?= $nim_val ?>" <?= ($mode_val == "edit") ? "readonly style='background-color:#eee;'" : "required" ?>>
            
            <label>Nama Mahasiswa:</label>
            <input type="text" name="nama_mhs" maxlength="30" value="<?= $nama_val ?>" required>
            
            <label>Mata Kuliah:</label>
            <input type="text" name="matakuliah" maxlength="20" value="<?= $matkul_val ?>" required>
            
            <label>Kehadiran (Maks 21):</label>
            <input type="number" name="jmlhadir" max="21" value="<?= $hadir_val ?>" required>
            
            <label>Nilai Tugas:</label>
            <input type="number" name="tugas" step="0.01" value="<?= $tugas_val ?>" required>
            
            <label>Nilai UTS:</label>
            <input type="number" name="uts" step="0.01" value="<?= $uts_val ?>" required>
            
            <label>Nilai UAS:</label>
            <input type="number" name="uas" step="0.01" value="<?= $uas_val ?>" required>
            
            <input type="submit" name="simpan" value="<?= ($mode_val == "edit") ? "Update Data" : "Simpan Data" ?>">
            <?php if($mode_val == "edit"): ?>
                <a href="crud_nilai.php" style="margin-left:10px;">Batal Edit</a>
            <?php endif; ?>
        </form>
    </div>

    <h3>Daftar Nilai Mahasiswa</h3>
    <p><em>* Klik pada judul kolom untuk menyortir data (Naik/Turun)</em></p>
    <table border="1">
        <tr>
            <th><a href="?kolom=nim&urutan=<?= $urutan_baru ?>">NIM</a></th>
            <th><a href="?kolom=nama_mhs&urutan=<?= $urutan_baru ?>">Nama Mahasiswa</a></th>
            <th><a href="?kolom=matakuliah&urutan=<?= $urutan_baru ?>">Matakuliah</a></th>
            <th><a href="?kolom=jmlhadir&urutan=<?= $urutan_baru ?>">Hadir</a></th>
            <th><a href="?kolom=tugas&urutan=<?= $urutan_baru ?>">Tugas (20%)</a></th>
            <th><a href="?kolom=uts&urutan=<?= $urutan_baru ?>">UTS (30%)</a></th>
            <th><a href="?kolom=uas&urutan=<?= $urutan_baru ?>">UAS (40%)</a></th>
            <th><a href="?kolom=nilai_akhir&urutan=<?= $urutan_baru ?>">Nilai Akhir</a></th>
            <th><a href="?kolom=grade&urutan=<?= $urutan_baru ?>">Grade</a></th>
            <th>Aksi</th>
        </tr>
        
        <?php
        $query_tampil = "SELECT * FROM tblnilai ORDER BY $kolom $urutan";
        $hasil_tampil = mysqli_query($koneksi, $query_tampil);

        while($row = mysqli_fetch_array($hasil_tampil)) {
            echo "<tr>";
            echo "<td>" . $row['nim'] . "</td>";
            echo "<td>" . $row['nama_mhs'] . "</td>";
            echo "<td>" . $row['matakuliah'] . "</td>";
            echo "<td>" . $row['jmlhadir'] . "</td>";
            echo "<td>" . $row['tugas'] . "</td>";
            echo "<td>" . $row['uts'] . "</td>";
            echo "<td>" . $row['uas'] . "</td>";
            echo "<td>" . $row['nilai_akhir'] . "</td>";
            echo "<td>" . $row['grade'] . "</td>";
            echo "<td>
                    <a href='?edit=" . $row['nim'] . "'>Edit</a> | 
                    <a href='?hapus=" . $row['nim'] . "' onclick=\"return confirm('Yakin ingin menghapus data ini?');\">Hapus</a>
                  </td>";
            echo "</tr>";
        }
        ?>
    </table>
</body>
</html>