<html>
<head><title>Menu Program PHP</title></head>
<body>
    <h3>Materi Pemrograman PHP</h3>
    <p>[1] Penggunaan IF (Nilai Akademik)</p>
    <p>[2] Penggunaan SWITCH..CASE (Kalkulator)</p>
    <p>[3] Penggunaan Looping (Ganjil habis dibagi 3)</p>
    <p>[4] Penggunaan Array (Info Array)</p>
    
    <form method="post" action="">
        Pilih Materi yang ingin anda pelajari [1|2|3|4] : <br>
        <input type="number" name="pilihan" min="1" max="4" required>
        <input type="submit" name="kirim" value="Kirim">
    </form>
    <hr>

    <?php
    // Fungsi 1: Nilai Akademik
    function programNilai() {
        echo "<h4>Program Nilai Akademik (Simulasi)</h4>";
        $nilai = 88;
        echo "Nilai Akhir = $nilai <br>";
        if ($nilai >= 80) { echo "Grade = A (Lulus)"; } 
        else { echo "Grade = B"; }
    }

    // Fungsi 2: Kalkulator Sederhana
    function programKalkulator() {
        echo "<h4>Program Kalkulator (Simulasi)</h4>";
        $a = 10; $b = 5;
        echo "Angka: $a dan $b <br>";
        echo "Penjumlahan: " . ($a + $b) . "<br>";
        echo "Pengurangan: " . ($a - $b) . "<br>";
    }

    // Fungsi 3: Looping
    function programLooping() {
        echo "<h4>Bilangan Ganjil yang habis dibagi 3 (1-30)</h4>";
        $jumlah = 0;
        for($i = 1; $i <= 30; $i++) {
            if($i % 2 != 0 && $i % 3 == 0) {
                echo "$i ";
                $jumlah++;
            }
        }
        echo "<br>Jumlah bilangan: $jumlah";
    }

    // Fungsi 4: Array
    function programArray() {
        echo "<h4>Simulasi Data Array</h4>";
        $buah = array("Apel", "Mangga", "Jeruk");
        foreach($buah as $b) {
            echo "- $b <br>";
        }
    }

    // Logika Pemilihan Menu
    if (isset($_POST['kirim'])) {
        $pilihan = $_POST['pilihan'];
        
        switch ($pilihan) {
            case 1:
                programNilai();
                break;
            case 2:
                programKalkulator();
                break;
            case 3:
                programLooping();
                break;
            case 4:
                programArray();
                break;
            default:
                echo "Pilihan tidak valid.";
                break;
        }
    }
    ?>
</body>
</html>