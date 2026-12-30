<?php

use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\LoginController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\PengaturanController;
use App\Http\Controllers\FotoController;
use App\Http\Controllers\TokoController;
use Illuminate\Support\Facades\Route;

Route::get('/', [TokoController::class, 'menu'])->name('menu');
Route::get('/kontak', [TokoController::class, 'kontak'])->name('kontak');
Route::post('/pesanan', [TokoController::class, 'pesan'])->middleware('throttle:10,1')->name('pesan');
Route::get('/pesanan/{order:token}', [TokoController::class, 'pesanan'])->whereUuid('order')->name('pesanan');

// Tanpa sesi, supaya gambar bisa disimpan di cache.
Route::get('/foto/{nama}', FotoController::class)->withoutMiddleware('web')->name('foto');

Route::prefix('admin')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('login', [LoginController::class, 'form'])->name('login');
        Route::post('login', [LoginController::class, 'masuk'])->middleware('throttle:login');
    });

    Route::middleware('auth')->name('admin.')->group(function () {
        Route::get('/', [LaporanController::class, 'index'])->name('laporan');
        Route::get('unduh', [LaporanController::class, 'unduh'])->name('unduh');
        Route::patch('pesanan/{order}', [LaporanController::class, 'status'])->whereNumber('order')->name('status');

        Route::get('menu', [MenuController::class, 'index'])->name('menu');
        Route::post('menu', [MenuController::class, 'simpan'])->name('menu.simpan');
        Route::put('menu/{product}', [MenuController::class, 'ubah'])->whereNumber('product')->name('menu.ubah');

        Route::get('pengaturan', [PengaturanController::class, 'form'])->name('pengaturan');
        Route::put('pengaturan/whatsapp', [PengaturanController::class, 'whatsapp'])->name('whatsapp');
        Route::put('pengaturan/sandi', [PengaturanController::class, 'sandi'])->name('sandi');

        Route::post('keluar', [LoginController::class, 'keluar'])->name('keluar');
    });
});
