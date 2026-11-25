<html>
<head><title>Luas Segitiga Array</title></head>
<body>
    <h3>MENGHITUNG LUAS SEGITIGA</h3>
    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>NO</th><th>ALAS</th><th>TINGGI</th><th>LUAS</th>
        </tr>
        <?php
        // Cara 1: Mendefinisikan data langsung dalam array
        $alas = array(10, 15, 20, 25, 30);
        $tinggi = array(5, 8, 12, 10, 15);

        for ($i = 0; $i < 5; $i++) {
            $luas = 0.5 * $alas[$i] * $tinggi[$i];
            $no = $i + 1;
            echo "<tr>";
            echo "<td>$no</td>";
            echo "<td>{$alas[$i]}</td>";
            echo "<td>{$tinggi[$i]}</td>";
            echo "<td>$luas</td>";
            echo "</tr>";
        }
        ?>
    </table>
</body>
</html>