<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
// PENTING: Panggil Model Laboratorium
use App\Models\Laboratorium;

class LaboratoriumController extends Controller
{
    // Fungsi 1: Menampilkan seluruh data laboratorium dan akumulasi total PC
    public function index()
    {
        // 1. Ambil seluruh data lab dari Model
        $daftar_lab = Laboratorium::ambilSemuaLab();

        // 2. Hitung total unit PC keseluruhan
        $total_pc = 0;
        foreach ($daftar_lab as $lab) {
            $total_pc += $lab['kapasitas_pc'];
        }

        // 3. Kirim data ke View 'lab_index.blade.php'
        return view('lab_index', [
            'judul_halaman' => 'Direktori & Inventaris Laboratorium Komputer',
            'daftar_lab'    => $daftar_lab,
            'total_pc'      => $total_pc,
            'filter_aktif'  => 'Semua'
        ]);
    }

    // Fungsi 2: Menampilkan rincian detail satu laboratorium berdasarkan kode (misal: LAB-01)
    public function detail($kode)
    {
        // 1. Cari data lab spesifik dari Model
        $lab = Laboratorium::cariKodeLab($kode);

        // 2. Jika kode lab tidak ditemukan, picu halaman 404
        if (!$lab) {
            abort(404, 'Data Laboratorium dengan kode [' . htmlspecialchars($kode) . '] tidak ditemukan.');
        }

        // 3. Kirim data ke View 'lab_detail.blade.php'
        return view('lab_detail', [
            'lab' => $lab
        ]);
    }

    // Fungsi 3: Memfilter daftar lab berdasarkan status ('Tersedia' atau 'Sedang Maintenance')
    public function statusLab($status = 'Tersedia')
    {
        // 1. Ambil data terfilter dari Model
        $daftar_lab = Laboratorium::filterBerdasarkanStatus($status);

        // 2. Hitung total unit PC dari hasil filter
        $total_pc = 0;
        foreach ($daftar_lab as $lab) {
            $total_pc += $lab['kapasitas_pc'];
        }

        // 3. Kirim data ke View 'lab_index.blade.php' dengan status filter aktif
        return view('lab_index', [
            'judul_halaman' => 'Direktori Laboratorium - Status: ' . ucfirst($status),
            'daftar_lab'    => $daftar_lab,
            'total_pc'      => $total_pc,
            'filter_aktif'  => ucfirst($status)
        ]);
    }
}
