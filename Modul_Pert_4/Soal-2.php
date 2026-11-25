<html>
<head>
<title>Penggunaan For</title>
</head>
<body>
    <h3>Tabel Perkalian</h3>
    <hr style="width: 250px; margin-left: 0;">
    <?php
    // Nilai awal 15, kondisi sampai 45, penambahannya 2 (agar selalu ganjil)
    for ($i = 15; $i <= 45; $i += 2) {
        $hasil = 12 * $i;
        echo "12 * $i = $hasil <br>";
    }
    ?>
</body>
</html>