<?php
$pegawai = array(
    array("nip" => "123456", "nama" => "Joko", "alamat" => "Jakarta", "jabatan" => "Manager"),
    array("nip" => "123457", "nama" => "Bobi", "alamat" => "Depok", "jabatan" => "Adm"),
    array("nip" => "123458", "nama" => "Sandi", "alamat" => "Tangerang Selatan", "jabatan" => "Teknisi"),
    array("nip" => "123459", "nama" => "Dina", "alamat" => "Jakarta", "jabatan" => "Operator")
);

$jml_pegawai = count($pegawai);

for($i = 0; $i < $jml_pegawai; $i++) {
    echo $pegawai[$i]["nip"] . " - ";
    echo $pegawai[$i]["nama"] . " - ";
    echo $pegawai[$i]["alamat"] . " - ";
    echo $pegawai[$i]["jabatan"] . "<br>";
}
?>