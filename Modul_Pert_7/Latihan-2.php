<html>
<head><title>Function UDF Kalkulator</title></head>
<body>
    <form method="post" action="">
        Masukkan Bilangan Pertama: <br>
        <input type="text" name="A1" size="10"> <br>
        Masukkan Bilangan Kedua: <br>
        <input type="text" name="B1" size="10"> <br>
        <input type="submit" name="hitung" value="hitung">
    </form>

    <?php
    if(isset($_POST['hitung'])) {
        $A1 = $_POST["A1"];
        $B1 = $_POST["B1"];

        function jumlah1($A1, $B1) { return $A1 + $B1; }
        function kurang1($A1, $B1) { return $A1 - $B1; }
        function kali1($A1, $B1) { return $A1 * $B1; }
        function bagi1($A1, $B1) { 
            if($B1 == 0) return "Tak terhingga (dibagi 0)";
            return $A1 / $B1; 
        }

        echo "<br>Bilangan Pertama: $A1 <br>";
        echo "Bilangan Kedua: $B1 <br><br>";

        $jumlahbil1 = jumlah1($A1, $B1);
        echo "Hasil Penjumlahan 2 buah bilangan <br>";
        printf("Penjumlahan antara: %d + %d = %d <br><br>", $A1, $B1, $jumlahbil1);

        $kurangbil1 = kurang1($A1, $B1);
        echo "Hasil Pengurangan 2 buah bilangan <br>";
        printf("Pengurangan antara: %d - %d = %d <br><br>", $A1, $B1, $kurangbil1);

        $kalibil1 = kali1($A1, $B1);
        echo "Hasil Perkalian 2 buah bilangan <br>";
        printf("Perkalian antara: %d * %d = %d <br><br>", $A1, $B1, $kalibil1);

        $bagibil1 = bagi1($A1, $B1);
        echo "Hasil Pembagian 2 buah bilangan <br>";
        printf("Pembagian antara: %d / %d = %s <br><br>", $A1, $B1, $bagibil1);
    }
    ?>
</body>
</html>