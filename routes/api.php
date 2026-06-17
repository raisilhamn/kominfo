<?php

use App\Http\Controllers\Api\JabatanController;
use App\Http\Controllers\Api\PegawaiController;
use App\Http\Controllers\Api\PresensiController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->prefix('v1')->group(function () {
    // Jabatan
    Route::post('/jabatan', [JabatanController::class, 'store']);
    Route::get('/jabatan', [JabatanController::class, 'index']);
    Route::get('/jabatan/{jabatan}', [JabatanController::class, 'show']);
    Route::put('/jabatan/{jabatan}', [JabatanController::class, 'update']);
    Route::delete('/jabatan/{jabatan}', [JabatanController::class, 'destroy']);

    // Pegawai
    Route::post('/pegawai', [PegawaiController::class, 'store']);
    Route::get('/pegawai', [PegawaiController::class, 'index']);
    Route::get('/pegawai/{pegawai}', [PegawaiController::class, 'show']);
    Route::put('/pegawai/{pegawai}', [PegawaiController::class, 'update']);
    Route::delete('/pegawai/{pegawai}', [PegawaiController::class, 'destroy']);
    Route::get('/pegawai/{pegawai}/gaji', [PegawaiController::class, 'gaji']);

    // Presensi
    Route::post('/presensi', [PresensiController::class, 'store']);
    Route::get('/presensi', [PresensiController::class, 'index']);
    Route::get('/presensi/{presensi}', [PresensiController::class, 'show']);
    Route::put('/presensi/{presensi}', [PresensiController::class, 'update']);
    Route::delete('/presensi/{presensi}', [PresensiController::class, 'destroy']);
});
