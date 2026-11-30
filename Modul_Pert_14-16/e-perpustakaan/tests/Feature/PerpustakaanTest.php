<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Buku;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class PerpustakaanTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Pengujian 1: Akses halaman Katalog API Buku mengembalikan HTTP 200 OK.
     */
    public function test_halaman_katalog_api_dapat_diakses(): void
    {
        $response = $this->get('/perpus/katalog-api');

        $response->assertStatus(200);
        $response->assertSee('Katalog Koleksi Pustaka');
    }

    /**
     * Pengujian 2: API GET /api/buku mengembalikan respons JSON valid berstatus true.
     */
    public function test_api_buku_index_mengembalikan_json(): void
    {
        Buku::create([
            'kode_buku'  => 'BK-INIT',
            'judul_buku' => 'Buku Inisialisasi Tes',
            'penulis'    => 'Penulis Tester',
            'stok'       => 5
        ]);

        $response = $this->getJson('/api/buku');

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'status',
            'pesan',
            'data'
        ]);
        $response->assertJson([
            'status' => true
        ]);
    }

    /**
     * Pengujian 3: API POST /api/buku berhasil menambah buku dan mengembalikan HTTP 201.
     */
    public function test_api_buku_berhasil_menambah_data(): void
    {
        $payload = [
            'kode_buku'  => 'BK-TEST-1001',
            'judul_buku' => 'Buku Uji Otomatis Unit Test',
            'penulis'    => 'Quality Assurance Team',
            'stok'       => 15
        ];

        $response = $this->postJson('/api/buku', $payload);

        $response->assertStatus(201);
        $response->assertJson([
            'status' => true,
            'pesan'  => 'Buku baru berhasil ditambahkan ke katalog perpustakaan (201 Created)!'
        ]);

        $this->assertDatabaseHas('bukus', [
            'kode_buku' => 'BK-TEST-1001'
        ]);
    }

    /**
     * Pengujian 4: Validasi gagal saat kode buku duplikat mengembalikan HTTP 422.
     */
    public function test_api_buku_validasi_gagal_jika_kode_duplikat(): void
    {
        Buku::create([
            'kode_buku'  => 'BK-DUP-01',
            'judul_buku' => 'Buku Pertama',
            'penulis'    => 'Penulis Pertama',
            'stok'       => 5
        ]);

        $payload = [
            'kode_buku'  => 'BK-DUP-01',
            'judul_buku' => 'Buku Duplikat',
            'penulis'    => 'Penulis Duplikat',
            'stok'       => 3
        ];

        $response = $this->postJson('/api/buku', $payload);

        $response->assertStatus(422);
        $response->assertJson([
            'status' => false
        ]);
    }

    /**
     * Pengujian 5: Error Handling pada simulasi pinjam ketika durasi > 14 hari mengembalikan HTTP 400.
     */
    public function test_simulasi_pinjam_melebihi_batas_mengembalikan_error_handling_400(): void
    {
        $buku = Buku::create([
            'kode_buku'  => 'BK-LOAN-01',
            'judul_buku' => 'Buku Uji Peminjaman',
            'penulis'    => 'Penulis Perpustakaan',
            'stok'       => 4
        ]);

        $response = $this->postJson("/api/buku/{$buku->id}/simulasi-pinjam", [
            'hari_pinjam' => 20
        ]);

        $response->assertStatus(400);
        $response->assertJson([
            'status' => false
        ]);
        $response->assertSee('melampaui batas 14 hari');
    }

    /**
     * Pengujian 6: URL tidak terdaftar mengembalikan HTTP 404 dengan view custom error 404.
     */
    public function test_url_tidak_ditemukan_mengembalikan_custom_404(): void
    {
        $response = $this->get('/perpus/alamat-pasti-tidak-ada-99999');

        $response->assertStatus(404);
        $response->assertSee('Halaman Pustaka Tidak Ditemukan');
        $response->assertSee('Koleksi atau Halaman Tidak Ditemukan');
    }

    /**
     * Pengujian 7: Halaman Laporan Koleksi Buku (Modul 17) dapat diakses dan difilter.
     */
    public function test_halaman_laporan_perpus_dan_export_berfungsi(): void
    {
        Buku::create([
            'kode_buku'  => 'BK-RPT-01',
            'judul_buku' => 'Buku Uji Laporan PDF',
            'penulis'    => 'Tim Penguji',
            'stok'       => 12
        ]);

        $resIndex = $this->get('/perpus/laporan?status=Tersedia');
        $resIndex->assertStatus(200);
        $resIndex->assertSee('BK-RPT-01');

        $resPdf = $this->get('/perpus/laporan/pdf?status=Tersedia&mode=stream');
        $resPdf->assertStatus(200);
        $this->assertStringContainsString('application/pdf', $resPdf->headers->get('Content-Type'));

        $resCsv = $this->get('/perpus/laporan/excel?status=Tersedia');
        $resCsv->assertStatus(200);
        $this->assertStringContainsString('text/csv', $resCsv->headers->get('Content-Type'));
    }
}
