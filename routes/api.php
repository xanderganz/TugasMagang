<?php

use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\JadwalApiController;
use Illuminate\Support\Facades\Route;

Route::post('/login/guru', [AuthController::class, 'loginGuru']);
Route::post('/login/murid', [AuthController::class, 'loginMurid']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/absensi', [AbsensiController::class, 'store']);
    Route::get('/absensi/status-hari-ini', [AbsensiController::class, 'statusHariIni']);
    Route::get('/absensi/riwayat', [AbsensiController::class, 'riwayat']);
    Route::get('/jadwal', [JadwalApiController::class, 'index']);
});