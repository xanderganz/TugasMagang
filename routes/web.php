<?php

use App\Http\Controllers\AuthWebController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\MapelController;
use App\Http\Controllers\MuridController;
use App\Http\Controllers\RekapAbsensiController;
use App\Http\Controllers\WaliKelasController;
use Illuminate\Support\Facades\Route;

// Login (publik)
Route::get('/login', [AuthWebController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthWebController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthWebController::class, 'logout'])->name('logout');

Route::redirect('/', '/login');

// Khusus superadmin (is_admin = 1) - kendali penuh
Route::middleware(['auth:guru', 'admin'])->group(function () {
    Route::get('/guru', [GuruController::class, 'index'])->name('guru.index');
    Route::post('/guru', [GuruController::class, 'store'])->name('guru.store');
    Route::put('/guru/{guru}', [GuruController::class, 'update'])->name('guru.update');
    Route::delete('/guru/{guru}', [GuruController::class, 'destroy'])->name('guru.destroy');

    Route::get('/mapel', [MapelController::class, 'index'])->name('mapel.index');
    Route::post('/mapel', [MapelController::class, 'store'])->name('mapel.store');
    Route::put('/mapel/{mapel}', [MapelController::class, 'update'])->name('mapel.update');
    Route::delete('/mapel/{mapel}', [MapelController::class, 'destroy'])->name('mapel.destroy');

    Route::get('/kelas', [KelasController::class, 'index'])->name('kelas.index');
    Route::post('/kelas', [KelasController::class, 'store'])->name('kelas.store');
    Route::put('/kelas/{kelas}', [KelasController::class, 'update'])->name('kelas.update');
    Route::delete('/kelas/{kelas}', [KelasController::class, 'destroy'])->name('kelas.destroy');

    Route::get('/murid', [MuridController::class, 'index'])->name('murid.index');
    Route::post('/murid', [MuridController::class, 'store'])->name('murid.store');
    Route::put('/murid/{murid}', [MuridController::class, 'update'])->name('murid.update');
    Route::delete('/murid/{murid}', [MuridController::class, 'destroy'])->name('murid.destroy');

    Route::get('/jadwal', [JadwalController::class, 'index'])->name('jadwal.index');
    Route::post('/jadwal', [JadwalController::class, 'store'])->name('jadwal.store');
    Route::put('/jadwal/{jadwal}', [JadwalController::class, 'update'])->name('jadwal.update');
    Route::delete('/jadwal/{jadwal}', [JadwalController::class, 'destroy'])->name('jadwal.destroy');

    Route::get('/rekap-absensi', [RekapAbsensiController::class, 'index'])->name('rekap.index');
});

// Khusus wali kelas (guru is_admin=0 tapi wali dari suatu Kelas) - scoped ke kelasnya sendiri
Route::middleware(['auth:guru', 'wali_kelas'])->prefix('wali')->name('wali.')->group(function () {
    Route::get('/', [WaliKelasController::class, 'dashboard'])->name('dashboard');
    Route::get('/murid', [WaliKelasController::class, 'murid'])->name('murid');
    Route::put('/murid/{murid}/reset-password', [WaliKelasController::class, 'resetPasswordMurid'])->name('murid.resetPassword');
    Route::get('/jadwal', [WaliKelasController::class, 'jadwal'])->name('jadwal');
    Route::get('/rekap-absensi', [WaliKelasController::class, 'rekapAbsensi'])->name('rekap');
});