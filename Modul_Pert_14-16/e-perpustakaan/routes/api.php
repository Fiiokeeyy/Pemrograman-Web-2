<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\BukuApiController;

// Endpoint CRUD RESTful API Buku: /api/buku
Route::apiResource('buku', BukuApiController::class);

// Endpoint Pengujian Error Handling & Business Logic: /api/buku/{id}/simulasi-pinjam
Route::post('buku/{id}/simulasi-pinjam', [BukuApiController::class, 'simulasiPinjam']);
