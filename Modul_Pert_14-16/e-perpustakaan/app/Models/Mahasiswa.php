<?php
namespace App\Models;
class Mahasiswa {
    private static $data_mahasiswa = [
        ['nim' => '231011011', 'nama' => 'Budi', 'prodi' => 'Teknik Informatika', 'ipk' => 3.5],
        ['nim' => '231011012', 'nama' => 'Siti', 'prodi' => 'Sistem Informasi', 'ipk' => 3.7],
        ['nim' => '231011013', 'nama' => 'Andi', 'prodi' => 'Teknik Komputer', 'ipk' => 3.2],
    ];

    public static function getAllMahasiswa() {
        return self::$data_mahasiswa;
    }
}