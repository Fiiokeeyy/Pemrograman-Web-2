<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class PerpusLaporanController extends Controller
{
    /**
     * Mengambil data buku dari database MySQL sesuai filter status stok.
     */
    private function ambilDataBuku(string $status = 'Semua')
    {
        $query = Buku::orderBy('kode_buku', 'asc');

        if ($status === 'Tersedia') {
            $query->where('stok', '>', 0);
        } elseif ($status === 'Menipis') {
            $query->where('stok', '>', 0)->where('stok', '<=', 5);
        } elseif ($status === 'Habis') {
            $query->where('stok', '<=', 0);
        }

        $buku = $query->get();

        $totalJudul = $buku->count();
        $totalStok = (int) $buku->sum('stok');
        $stokTersedia = $buku->where('stok', '>', 0)->count();

        return [
            'buku' => $buku,
            'rekap' => [
                'total_judul' => $totalJudul,
                'total_stok' => $totalStok,
                'judul_tersedia' => $stokTersedia,
            ],
        ];
    }

    /**
     * 1. Halaman Utama Laporan Inventaris Koleksi Buku (/perpus/laporan)
     */
    public function index(Request $request)
    {
        $status = $request->query('status', 'Semua');
        $hasil = $this->ambilDataBuku($status);

        return view('perpus_laporan', [
            'daftar_buku' => $hasil['buku'],
            'rekap' => $hasil['rekap'],
            'status_aktif' => $status,
        ]);
    }

    /**
     * 2. Export / Preview Laporan PDF Resmi menggunakan DomPDF (/perpus/laporan/pdf)
     */
    public function exportPdf(Request $request)
    {
        $status = $request->query('status', 'Semua');
        $mode = $request->query('mode', 'download');
        $hasil = $this->ambilDataBuku($status);

        $pdf = Pdf::loadView('perpus_laporan_pdf', [
            'daftar_buku' => $hasil['buku'],
            'rekap' => $hasil['rekap'],
            'status_aktif' => $status,
            'tanggal_cetak' => date('d F Y'),
        ])->setPaper('a4', 'portrait');

        $namaFile = 'Laporan-Koleksi-Perpustakaan-' . $status . '-' . date('Ymd') . '.pdf';

        if ($mode === 'stream') {
            return $pdf->stream($namaFile);
        }

        return $pdf->download($namaFile);
    }

    /**
     * 3. Export Laporan Excel / CSV UTF-8 BOM (/perpus/laporan/excel)
     */
    public function exportExcel(Request $request)
    {
        $status = $request->query('status', 'Semua');
        $hasil = $this->ambilDataBuku($status);
        $daftarBuku = $hasil['buku'];
        $rekap = $hasil['rekap'];

        $namaFile = 'Laporan-Koleksi-Perpustakaan-' . $status . '-' . date('Ymd') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"$namaFile\"",
        ];

        return response()->streamDownload(function () use ($daftarBuku, $rekap, $status) {
            $handle = fopen('php://output', 'w');

            // UTF-8 BOM agar Excel membaca kolom & karakter dengan bersih
            fwrite($handle, "\xEF\xBB\xBF");

            // Header Kolom
            fputcsv($handle, ['No', 'Kode Buku', 'Judul Buku', 'Penulis', 'Stok Fisik', 'Status Ketersediaan'], ';');

            $no = 1;
            foreach ($daftarBuku as $buku) {
                $statusLabel = $buku->stok > 0 ? ($buku->stok <= 5 ? 'Stok Menipis' : 'Tersedia') : 'Stok Habis';
                fputcsv($handle, [
                    $no++,
                    $buku->kode_buku,
                    $buku->judul_buku,
                    $buku->penulis,
                    $buku->stok,
                    $statusLabel,
                ], ';');
            }

            // Rekapitulasi Total
            fputcsv($handle, [], ';');
            fputcsv($handle, ['', '', 'FILTER STATUS', $status, '', ''], ';');
            fputcsv($handle, ['', '', 'TOTAL JUDUL BUKU', $rekap['total_judul'] . ' Judul', '', ''], ';');
            fputcsv($handle, ['', '', 'TOTAL STOK EKSEMPLAR', $rekap['total_stok'] . ' Eksemplar', '', ''], ';');

            fclose($handle);
        }, $namaFile, $headers);
    }
}
