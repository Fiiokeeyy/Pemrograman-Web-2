<?php
$koneksi = mysqli_connect("localhost", "root", "", "lat_dbase");

// Cek koneksi
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>