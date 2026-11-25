<?php
$nama = "aufa wafi dhaifullah";
$prodi = "teknik informatika";
$kampus = "universitas pamulang";

$nama_format = ucwords($nama);
$prodi_format = ucwords($prodi);
$kampus_format = ucwords($kampus);

echo "<h3>Biodata Diri - " . date('l, d F Y') . "</h3>";
echo "Nama : $nama_format (Jumlah karakter: " . strlen($nama_format) . ")<br>";
echo "Program Studi : $prodi_format (Jumlah karakter: " . strlen($prodi_format) . ")<br>";
echo "Kampus : $kampus_format (Jumlah karakter: " . strlen($kampus_format) . ")<br>";
?>