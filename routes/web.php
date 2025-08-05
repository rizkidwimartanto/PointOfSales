<?php

use App\Http\Controllers\BarangController;
use App\Http\Controllers\KasirController;
use App\Http\Controllers\TransaksiController;
use Illuminate\Support\Facades\Route;


Route::controller(KasirController::class)->group(function () {
    // Route::get('/', 'index')->name('kasir.index');
    Route::post('/kasir/simpan', 'simpan');
    Route::post('/kasir/transaksi', 'storeTransaksi')->name('kasir.store');
    Route::post('/kasir/get-barang', 'getBarang')->name('kasir.getBarang');
});

Route::controller(BarangController::class)->group(function () {
    Route::get('/', 'index')->name('barang.index');
    Route::post('/barang/tambah', 'store')->name('barang.store');
});

Route::controller(TransaksiController::class)->group(function () {
    Route::get('/transaksi', 'index')->name('transaksi.index');
    Route::post('/transaksi/store', 'store')->name('transaksi.store');
});
