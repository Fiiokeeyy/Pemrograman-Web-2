<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Buku;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seeding akun pengujian otentikasi role
        User::firstOrCreate(
            ['email' => 'admin@perpus.ac.id'],
            [
                'name'     => 'Pustakawan Utama',
                'password' => bcrypt('password123'),
                'role'     => 'pustakawan',
            ]
        );

        User::firstOrCreate(
            ['email' => 'aufa@mahasiswa.ac.id'],
            [
                'name'     => 'Aufa Wafi Dhaifullah',
                'password' => bcrypt('password123'),
                'role'     => 'anggota',
            ]
        );

        User::firstOrCreate(
            ['email' => 'admin@kampus.ac.id'],
            [
                'name'     => 'Administrator SIAKAD',
                'password' => bcrypt('password123'),
                'role'     => 'admin',
            ]
        );

        User::firstOrCreate(
            ['email' => 'mahasiswa@kampus.ac.id'],
            [
                'name'     => 'Mahasiswa Reguler',
                'password' => bcrypt('password123'),
                'role'     => 'mahasiswa',
            ]
        );

        // Seeding koleksi awal buku perpustakaan
        Buku::firstOrCreate(
            ['kode_buku' => 'BK-001'],
            [
                'judul_buku' => 'Pemrograman Web Modern dengan Laravel & Vue',
                'penulis'    => 'Taylor Otwell & Tim',
                'stok'       => 10
            ]
        );

        Buku::firstOrCreate(
            ['kode_buku' => 'BK-002'],
            [
                'judul_buku' => 'Arsitektur RESTful API & Clean Code Architecture',
                'penulis'    => 'Robert C. Martin',
                'stok'       => 5
            ]
        );

        Buku::firstOrCreate(
            ['kode_buku' => 'BK-003'],
            [
                'judul_buku' => 'Mastering Database Design & Query Optimization',
                'penulis'    => 'C.J. Date',
                'stok'       => 8
            ]
        );
    }
}
