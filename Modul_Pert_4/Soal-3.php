<html>
<head>
<title>Deret Bilangan Ganjil Kelipatan 3</title>
</head>
<body>
    <form method="post" action="">
        Nilai Awal: 
        <input type="text" name="awal" size="5"><br><br>
        Nilai Akhir: 
        <input type="text" name="akhir" size="5"><br><br>
        <input type="submit" name="hitung" value="Hitung">
    </form>

    <?php
    if (isset($_POST['hitung'])) {
        $awal = intval($_POST['awal']);
        $akhir = intval($_POST['akhir']);
        
        $deret = [];
        $total_nilai = 0;

        // Looping dari nilai awal sampai nilai akhir
        for ($i = $awal; $i <= $akhir; $i++) {
            // Cek apakah bilangan ganjil (modulus 2 tidak nol) DAN habis dibagi 3 (modulus 3 sama dengan nol)
            if ($i % 2 != 0 && $i % 3 == 0) {
                $deret[] = $i; // Masukkan angka ke dalam array
                $total_nilai += $i; // Tambahkan ke total nilai
            }
        }

        // Menghitung banyak bilangan yang ditemukan
        $banyak_bilangan = count($deret);
        
        // Menggabungkan array menjadi string untuk ditampilkan
        $tampil_deret = implode(", ", $deret);
        $tampil_penjumlahan = implode("+", $deret);

        echo "<br>Maka deret bilangan yang tampil $tampil_deret <br>";
        echo "Jumlah bilangan $banyak_bilangan <br>";
        echo "Jumlah nilai bilangan: $tampil_penjumlahan = $total_nilai <br>";
    }
    ?>
</body>
</html>