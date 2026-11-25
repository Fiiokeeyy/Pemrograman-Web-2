<?php
$buah1 = array("Apel", "Mangga", "Jeruk", "Pisang");

echo "Menampilkan Cara 1:<br>";
for($i = 0; $i < 4; $i++) {
    echo $buah1[$i] . "<br>";
}

// Cara 2
$buah2[0] = "Apel";
$buah2[1] = "Mangga";
$buah2[2] = "Jeruk";
$buah2[3] = "Pisang";

echo "<br>Menampilkan Cara 2:<br>";
for($i = 0; $i < 4; $i++) {
    echo $buah2[$i] . "<br>";
}
?>