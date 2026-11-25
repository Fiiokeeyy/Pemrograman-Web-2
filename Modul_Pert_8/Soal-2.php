<?php
$hari_ini = date("l");
$hari_indo = "";

switch ($hari_ini) {
    case 'Monday': $hari_indo = "Senin"; break;
    case 'Tuesday': $hari_indo = "Selasa"; break;
    case 'Wednesday': $hari_indo = "Rabu"; break;
    case 'Thursday': $hari_indo = "Kamis"; break;
    case 'Friday': $hari_indo = "Jumat"; break;
    case 'Saturday': $hari_indo = "Sabtu"; break;
    case 'Sunday': $hari_indo = "Minggu"; break;
}

echo "<h3>Jadwal Kuliah Hari Ini: $hari_indo</h3>";

if ($hari_indo == "Senin") {
    echo "- 07.40 - 09.00 WIB : Pemrograman Web 2 <br>";
    echo "- 09.00 - 11.30 WIB : Manajemen Proyek Informatika <br>";
} elseif ($hari_indo == "Kamis") {
    echo "- 08.00 - 10.30 WIB : Jaringan Komputer <br>";
} else {
    echo "Tidak ada jadwal kuliah hari ini. Waktunya istirahat atau mengerjakan tugas!";
}
?>