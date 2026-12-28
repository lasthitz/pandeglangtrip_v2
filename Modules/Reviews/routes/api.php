<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UlasanWisataController;
use App\Http\Controllers\Api\UlasanWisataApiController;

// UC-05 — Ulasan publik destinasi.
Route::get(
    'destinasi/{idTiketDestinasi}/ulasan',
    [UlasanWisataApiController::class, 'publik']
)->whereNumber('idTiketDestinasi');

// Akses media publik.
Route::get(
    'ulasan-wisata/media-publik/{idMedia}',
    [UlasanWisataController::class, 'tampilkanMedia']
)->whereNumber('idMedia');

// UC-05 — Pengelolaan ulasan wisatawan.
Route::middleware('auth:sanctum')
    ->prefix('ulasan-wisata')
    ->name('ulasan-wisata.')
    ->group(function () {

        // Akses pengelolaan berdasarkan pemesanan.
        Route::get(
            'pemesanan/{idPemesanan}',
            [UlasanWisataApiController::class, 'aksesPengelolaan']
        )
            ->whereNumber('idPemesanan')
            ->name('index');

        // Detail ulasan aktif.
        Route::get(
            '{idUlasan}',
            [UlasanWisataApiController::class, 'detail']
        )
            ->whereNumber('idUlasan')
            ->name('detail');

        // Histori ulasan.
        Route::get(
            '{idUlasan}/histori',
            [UlasanWisataApiController::class, 'histori']
        )
            ->whereNumber('idUlasan')
            ->name('histori');

        // Konfirmasi penghapusan.
        Route::get(
            'konfirmasi-hapus/{jenis}/{id}',
            [UlasanWisataApiController::class, 'konfirmasiHapus']
        )
            ->whereIn('jenis', ['ulasan', 'pesan'])
            ->whereNumber('id')
            ->name('konfirmasi-hapus');

        // Media dengan pemeriksaan hak akses.
        Route::get(
            'media/{idMedia}',
            [UlasanWisataController::class, 'tampilkanMedia']
        )
            ->whereNumber('idMedia')
            ->name('media');
    });

    // REST API UC-05 — CRUD Ulasan dan Balasan

Route::middleware('auth:sanctum')
    ->prefix('ulasan-wisata')
    ->name('ulasan-wisata.')
    ->group(function () {

        Route::post('pemesanan/{idPemesanan}', [
            UlasanWisataController::class,
            'tambahUlasan',
        ])
            ->whereNumber('idPemesanan')
            ->name('tambah');

        Route::post('{idUlasan}/ubah', [
            UlasanWisataController::class,
            'ubahUlasan',
        ])
            ->whereNumber('idUlasan')
            ->name('ubah');

        Route::delete('{idUlasan}', [
            UlasanWisataController::class,
            'hapusUlasan',
        ])
            ->whereNumber('idUlasan')
            ->name('hapus');

        Route::post('{idUlasan}/balasan', [
            UlasanWisataController::class,
            'tambahBalasan',
        ])
            ->whereNumber('idUlasan')
            ->name('balasan.tambah');

        Route::put('balasan/{idPesan}', [
            UlasanWisataController::class,
            'ubahBalasan',
        ])
            ->whereNumber('idPesan')
            ->name('balasan.ubah');

        Route::delete('balasan/{idPesan}', [
            UlasanWisataController::class,
            'hapusBalasan',
        ])
            ->whereNumber('idPesan')
            ->name('balasan.hapus');

    });