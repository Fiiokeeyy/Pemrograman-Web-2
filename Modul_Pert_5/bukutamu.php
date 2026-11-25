<html>
<head>
    <title>Buku Tamu</title>
</head>
<body>
    <h3>Buku Tamu</h3>
    <form method="post" action="">
        <table>
            <tr>
                <td>Nama</td>
                <td>:</td>
                <td><input type="text" name="nama" required></td>
            </tr>
            <tr>
                <td>Email</td>
                <td>:</td>
                <td><input type="email" name="email" required></td>
            </tr>
            <tr>
                <td valign="top">Komentar</td>
                <td valign="top">:</td>
                <td><textarea name="komentar" rows="4" cols="30" required></textarea></td>
            </tr>
            <tr>
                <td></td>
                <td></td>
                <td><input type="submit" name="simpan" value="Simpan"></td>
            </tr>
        </table>
    </form>

    <?php
    if (isset($_POST['simpan'])) {
        $nama = $_POST['nama'];
        $email = $_POST['email'];
        $komentar = $_POST['komentar'];
        $nama_file = "bukutamu.dat";

        // Menyusun teks yang akan disimpan
        $data_tamu = "Nama: $nama | Email: $email | Komentar: $komentar\n";

        // Membuka file dengan mode 'a' (append)
        $berkas = fopen($nama_file, "a");
        
        if ($berkas) {
            fputs($berkas, $data_tamu);
            fclose($berkas);
            echo "<p style='color: green;'>Data berhasil disimpan ke $nama_file!</p>";
        } else {
            echo "<p style='color: red;'>Gagal membuka berkas.</p>";
        }
    }
    ?>
</body>
</html>