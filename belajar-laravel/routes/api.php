<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\MahasiswaApiController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// 1. Endpoint CRUD RESTful API Mahasiswa (Latihan Modul 15): /api/mahasiswa
Route::apiResource('mahasiswa', MahasiswaApiController::class);
