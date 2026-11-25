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
        // Seeding akun pengujian
        User::create([
            'name'     => 'Pustakawan Utama',
            'email'    => 'admin@perpus.ac.id',
            'password' => bcrypt('password123'),
            'role'     => 'pustakawan',
        ]);

        User::create([
            'name'     => 'Aufa Mahasiswa',
            'email'    => 'aufa@mahasiswa.ac.id',
            'password' => bcrypt('password123'),
            'role'     => 'anggota',
        ]);

        // Seeding koleksi awal buku perpustakaan
        Buku::create([
            'kode_buku'  => 'BK-001',
            'judul_buku' => 'Pemrograman Web Modern dengan Laravel & Vue',
            'penulis'    => 'Taylor Otwell & Tim',
            'stok'       => 10
        ]);

        Buku::create([
            'kode_buku'  => 'BK-002',
            'judul_buku' => 'Arsitektur RESTful API & Clean Code Architecture',
            'penulis'    => 'Robert C. Martin',
            'stok'       => 5
        ]);

        Buku::create([
            'kode_buku'  => 'BK-003',
            'judul_buku' => 'Mastering Database Design & Query Optimization',
            'penulis'    => 'C.J. Date',
            'stok'       => 8
        ]);
    }
}
