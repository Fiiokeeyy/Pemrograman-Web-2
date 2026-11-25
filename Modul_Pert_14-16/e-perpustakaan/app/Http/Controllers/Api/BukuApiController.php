<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class BukuApiController extends Controller
{
    // 1. GET /api/buku -> Mengambil seluruh koleksi buku perpustakaan
    public function index()
    {
        try {
            $bukus = Buku::orderBy('id', 'desc')->get();

            return response()->json([
                'status'      => true,
                'pesan'       => 'Daftar katalog buku perpustakaan berhasil diambil',
                'jumlah_data' => $bukus->count(),
                'data'        => $bukus
            ], 200);
        } catch (\Exception $e) {
            Log::error('Gagal mengambil data buku: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return response()->json([
                'status' => false,
                'pesan'  => 'Terjadi kesalahan sistem internal saat memuat data buku.'
            ], 500);
        }
    }

    // 2. POST /api/buku -> Menambahkan buku baru ke katalog
    public function store(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'kode_buku'  => 'required|string|max:50|unique:bukus,kode_buku',
                'judul_buku' => 'required|string|max:200',
                'penulis'    => 'required|string|max:150',
                'stok'       => 'required|integer|min:0',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'pesan'  => 'Validasi gagal! Kode buku sudah terdaftar atau input tidak valid.',
                    'errors' => $validator->errors()
                ], 422);
            }

            $buku = Buku::create($request->only(['kode_buku', 'judul_buku', 'penulis', 'stok']));

            Log::info("Buku baru berhasil ditambahkan: [{$buku->kode_buku}] {$buku->judul_buku}");

            return response()->json([
                'status' => true,
                'pesan'  => 'Buku baru berhasil ditambahkan ke katalog perpustakaan (201 Created)!',
                'data'   => $buku
            ], 201);

        } catch (\Exception $e) {
            Log::error('Exception saat menyimpan buku: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return response()->json([
                'status' => false,
                'pesan'  => 'Gagal menyimpan buku ke database karena kegagalan server.'
            ], 500);
        }
    }

    // 3. GET /api/buku/{id} -> Mengambil detail 1 buku berdasarkan ID
    public function show(string $id)
    {
        try {
            $buku = Buku::find($id);

            if (!$buku) {
                return response()->json([
                    'status' => false,
                    'pesan'  => 'Data buku dengan ID [' . $id . '] tidak ditemukan di perpustakaan!'
                ], 404);
            }

            return response()->json([
                'status' => true,
                'pesan'  => 'Detail informasi buku berhasil ditemukan',
                'data'   => $buku
            ], 200);

        } catch (\Exception $e) {
            Log::error("Exception saat mengambil detail buku ID {$id}: " . $e->getMessage());
            return response()->json([
                'status' => false,
                'pesan'  => 'Terjadi kesalahan sistem saat memuat detail buku.'
            ], 500);
        }
    }

    // 4. PUT /api/buku/{id} -> Memperbarui informasi buku
    public function update(Request $request, string $id)
    {
        try {
            $buku = Buku::find($id);

            if (!$buku) {
                return response()->json([
                    'status' => false,
                    'pesan'  => 'Buku tidak ditemukan, gagal memperbarui data!'
                ], 404);
            }

            $validator = Validator::make($request->all(), [
                'kode_buku'  => 'required|string|max:50|unique:bukus,kode_buku,' . $id,
                'judul_buku' => 'required|string|max:200',
                'penulis'    => 'required|string|max:150',
                'stok'       => 'required|integer|min:0',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'pesan'  => 'Validasi gagal saat memperbarui data buku!',
                    'errors' => $validator->errors()
                ], 422);
            }

            $buku->update($request->only(['kode_buku', 'judul_buku', 'penulis', 'stok']));

            Log::info("Data buku ID {$id} berhasil diperbarui.");

            return response()->json([
                'status' => true,
                'pesan'  => 'Informasi buku berhasil diperbarui!',
                'data'   => $buku
            ], 200);

        } catch (\Exception $e) {
            Log::error("Exception saat update buku ID {$id}: " . $e->getMessage());
            return response()->json([
                'status' => false,
                'pesan'  => 'Gagal memperbarui data buku akibat kesalahan database.'
            ], 500);
        }
    }

    // 5. DELETE /api/buku/{id} -> Menghapus buku dari katalog
    public function destroy(string $id)
    {
        try {
            $buku = Buku::find($id);

            if (!$buku) {
                return response()->json([
                    'status' => false,
                    'pesan'  => 'Buku tidak ditemukan, gagal menghapus data!'
                ], 404);
            }

            $buku->delete();

            Log::info("Data buku ID {$id} berhasil dihapus dari sistem.");

            return response()->json([
                'status' => true,
                'pesan'  => 'Buku berhasil dihapus dari sistem perpustakaan!'
            ], 200);

        } catch (\Exception $e) {
            Log::error("Exception saat menghapus buku ID {$id}: " . $e->getMessage());
            return response()->json([
                'status' => false,
                'pesan'  => 'Gagal menghapus buku dari katalog.'
            ], 500);
        }
    }

    // 6. POST /api/buku/{id}/simulasi-pinjam -> Pengujian Error Handling & Business Logic Denda
    public function simulasiPinjam(Request $request, string $id)
    {
        try {
            $buku = Buku::find($id);

            if (!$buku) {
                return response()->json([
                    'status' => false,
                    'pesan'  => 'Buku tidak ditemukan!'
                ], 404);
            }

            $hariPinjam = $request->input('hari_pinjam', 7);

            // Business logic check: batas maksimal peminjaman adalah 14 hari
            if ($hariPinjam > 14) {
                $hariTerlambat = $hariPinjam - 14;
                $denda = $hariTerlambat * 2000; // Rp 2.000 per hari keterlambatan
                throw new \Exception("Durasi peminjaman ({$hariPinjam} hari) melampaui batas 14 hari. Estimasi denda: Rp " . number_format($denda, 0, ',', '.'));
            }

            if ($buku->stok <= 0) {
                throw new \Exception("Stok fisik buku '{$buku->judul_buku}' habis (0 eksemplar). Peminjaman ditolak.");
            }

            return response()->json([
                'status' => true,
                'pesan'  => 'Simulasi peminjaman buku disetujui.',
                'data'   => [
                    'kode_buku'   => $buku->kode_buku,
                    'judul_buku'  => $buku->judul_buku,
                    'hari_pinjam' => $hariPinjam,
                    'status'      => 'Disetujui'
                ]
            ], 200);

        } catch (\Exception $e) {
            // Pencatatan error ke laravel.log
            Log::warning("Peringatan Peminjaman Buku ID {$id}: " . $e->getMessage());

            return response()->json([
                'status'      => false,
                'pesan_error' => $e->getMessage()
            ], 400);
        }
    }
}
