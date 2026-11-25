<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Laboratorium;

class LaboratoriumController extends Controller
{
    public function index()
    {
        $daftar_lab = Laboratorium::ambilSemuaLab();

        $total_pc = 0;
        foreach ($daftar_lab as $lab) {
            $total_pc += $lab['kapasitas_pc'];
        }

        return view('lab_index', [
            'judul_halaman' => 'Direktori & Inventaris Laboratorium Komputer',
            'daftar_lab'    => $daftar_lab,
            'total_pc'      => $total_pc,
            'filter_aktif'  => 'Semua'
        ]);
    }

    public function detail($kode)
    {
        $lab = Laboratorium::cariKodeLab($kode);

        if (!$lab) {
            abort(404, 'Data Laboratorium dengan kode [' . htmlspecialchars($kode) . '] tidak ditemukan.');
        }

        return view('lab_detail', [
            'lab' => $lab
        ]);
    }

    public function statusLab($status = 'Tersedia')
    {
        $daftar_lab = Laboratorium::filterBerdasarkanStatus($status);

        $total_pc = 0;
        foreach ($daftar_lab as $lab) {
            $total_pc += $lab['kapasitas_pc'];
        }

        return view('lab_index', [
            'judul_halaman' => 'Direktori Laboratorium - Status: ' . ucfirst($status),
            'daftar_lab'    => $daftar_lab,
            'total_pc'      => $total_pc,
            'filter_aktif'  => ucfirst($status)
        ]);
    }
}
