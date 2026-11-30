<?php

namespace Tests\Feature;

use Tests\TestCase;

class LaporanTest extends TestCase
{
    public function test_halaman_laporan_kas_dapat_diakses(): void
    {
        $response = $this->get('/laporan');
        $response->assertStatus(200);
        $response->assertSee('Laporan Keuangan Kas Himpunan Mahasiswa');
        $response->assertSee('TRX-001');
    }

    public function test_filter_kategori_pemasukan_berfungsi(): void
    {
        $response = $this->get('/laporan?kategori=Pemasukan');
        $response->assertStatus(200);
        $response->assertSee('TRX-001');
        $response->assertDontSee('TRX-002');
    }

    public function test_export_pdf_dompdf_mengembalikan_file_pdf(): void
    {
        $response = $this->get('/laporan/pdf?kategori=Semua&mode=stream');
        $response->assertStatus(200);
        $this->assertStringContainsString('application/pdf', $response->headers->get('Content-Type'));
    }

    public function test_export_excel_csv_mengembalikan_csv_utf8(): void
    {
        $response = $this->get('/laporan/excel?kategori=Semua');
        $response->assertStatus(200);
        $this->assertStringContainsString('text/csv', $response->headers->get('Content-Type'));
    }
}
