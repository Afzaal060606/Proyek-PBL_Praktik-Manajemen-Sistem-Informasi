<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PenjualanController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| SIKOMA — Route Web
|--------------------------------------------------------------------------
| guest      : hanya untuk yang belum login (halaman login)
| auth       : wajib login
| role:xxx   : wajib login DAN punya peran tertentu (RoleMiddleware)
*/

Route::redirect('/', '/beranda');

// ===== Autentikasi =====
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.proses');
});

Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // ===== Beranda (semua peran, isi berbeda per peran) =====
    Route::get('/beranda', [BerandaController::class, 'index'])->name('beranda');

    // ===== MIS — Dashboard manajer =====
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->middleware('role:manajer')
        ->name('dashboard');

    // ===== TPS Penjualan — POS khusus kasir =====
    Route::middleware('role:kasir')->group(function () {
        Route::get('/penjualan/baru', [PenjualanController::class, 'create'])->name('penjualan.create');
        Route::post('/penjualan/keranjang', [PenjualanController::class, 'tambahItem'])->name('penjualan.keranjang.tambah');
        Route::patch('/penjualan/keranjang/{idBarang}', [PenjualanController::class, 'ubahQty'])->name('penjualan.keranjang.ubah');
        Route::delete('/penjualan/keranjang/{idBarang}', [PenjualanController::class, 'hapusItem'])->name('penjualan.keranjang.hapus');
        Route::post('/penjualan/keranjang-kosongkan', [PenjualanController::class, 'kosongkan'])->name('penjualan.keranjang.kosongkan');
        Route::post('/penjualan/pembeli', [PenjualanController::class, 'setPembeli'])->name('penjualan.pembeli');
        Route::post('/penjualan', [PenjualanController::class, 'store'])->name('penjualan.store');
    });

    // ===== TPS Penjualan — riwayat, struk, pembatalan (kasir & manajer) =====
    // Didaftarkan SETELAH /penjualan/baru agar "baru" tidak dibaca sebagai nomor transaksi
    Route::middleware('role:kasir,manajer')->group(function () {
        Route::get('/penjualan', [PenjualanController::class, 'index'])->name('penjualan.index');
        Route::get('/penjualan/{penjualan}', [PenjualanController::class, 'show'])->name('penjualan.show');
        Route::post('/penjualan/{penjualan}/batal', [PenjualanController::class, 'batal'])->name('penjualan.batal');
    });
});