<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * Uji akses rute direktori laboratorium komputer
     */
    public function test_halaman_laboratorium_dapat_diakses(): void
    {
        $response = $this->get('/laboratorium');
        $response->assertStatus(200);
        $response->assertSee('Direktori');
    }

    /**
     * Uji redirect halaman utama ke /laboratorium
     */
    public function test_halaman_utama_redirect_ke_laboratorium(): void
    {
        $response = $this->get('/');
        $response->assertRedirect('/laboratorium');
    }

    /**
     * Uji detail laboratorium
     */
    public function test_halaman_detail_laboratorium(): void
    {
        $response = $this->get('/laboratorium/detail/LAB-01');
        $response->assertStatus(200);
        $response->assertSee('LAB-01');
    }
}
