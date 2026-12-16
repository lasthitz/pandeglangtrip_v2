<?php

use Illuminate\Support\Facades\Route;
use Modules\Reviews\Http\Controllers\ReviewController;
use App\Http\Controllers\UlasanWisataController;

// =====================================================
// ROUTE BAWAAN KELOMPOK
// =====================================================

Route::post('/bookings/{booking}/review', [ReviewController::class, 'store'])->middleware(['auth', 'role:wisatawan'])->whereNumber('booking')->name('reviews.store');

// =====================================================
// UC-05 — ULASAN WISATA PUBLIK
// =====================================================

Route::get(
    '/destinasi/{idTiketDestinasi}/ulasan',
    [UlasanWisataController::class, 'lihatUlasanPublik']
)
    ->whereNumber('idTiketDestinasi')
    ->name('ulasan-wisata.publik');

Route::get(
    '/ulasan-wisata/media/{idMedia}',
    [UlasanWisataController::class, 'tampilkanMedia']
)
    ->whereNumber('idMedia')
    ->name('ulasan-wisata.media');

// =====================================================
// UC-05 — PENGELOLAAN ULASAN WISATAWAN
// =====================================================

Route::middleware(['auth', 'role:wisatawan'])
    ->prefix('ulasan-wisata')
    ->name('ulasan-wisata.')
    ->group(function () {

        // =============================================
        // AKSES PENGELOLAAN
        // =============================================

        Route::get(
            '/pemesanan/{idPemesanan}',
            [UlasanWisataController::class, 'aksesPengelolaan']
        )
            ->whereNumber('idPemesanan')
            ->name('index');

        // =============================================
        // CREATE ULASAN
        // =============================================

        Route::post(
            '/pemesanan/{idPemesanan}',
            [UlasanWisataController::class, 'tambahUlasan']
        )
            ->whereNumber('idPemesanan')
            ->name('tambah');

        // =============================================
        // READ ULASAN
        // =============================================

        Route::get(
            '/{idUlasan}',
            [UlasanWisataController::class, 'lihatUlasan']
        )
            ->whereNumber('idUlasan')
            ->name('detail');

        // =============================================
        // UPDATE ULASAN
        // =============================================

        Route::get(
            '/{idUlasan}/ubah',
            [UlasanWisataController::class, 'formUbahUlasan']
        )
            ->whereNumber('idUlasan')
            ->name('form-ubah');

        Route::put(
            '/{idUlasan}',
            [UlasanWisataController::class, 'ubahUlasan']
        )
            ->whereNumber('idUlasan')
            ->name('ubah');

        // =============================================
        // KONFIRMASI PENGHAPUSAN
        // =============================================

        Route::get(
            '/konfirmasi-hapus/{jenis}/{id}',
            [UlasanWisataController::class, 'periksaPenghapusan']
        )
            ->whereIn('jenis', ['ulasan', 'pesan'])
            ->whereNumber('id')
            ->name('konfirmasi-hapus');

        // =============================================
        // DELETE ULASAN
        // =============================================

        Route::delete(
            '/{idUlasan}',
            [UlasanWisataController::class, 'hapusUlasan']
        )
            ->whereNumber('idUlasan')
            ->name('hapus');

        // =============================================
        // HISTORI ULASAN
        // =============================================

        Route::get(
            '/{idUlasan}/histori',
            [UlasanWisataController::class, 'lihatHistori']
        )
            ->whereNumber('idUlasan')
            ->name('histori');

        // =============================================
        // CREATE BALASAN
        // =============================================

        Route::post(
            '/{idUlasan}/balasan',
            [UlasanWisataController::class, 'tambahBalasan']
        )
            ->whereNumber('idUlasan')
            ->name('balasan.tambah');

        // =============================================
        // UPDATE BALASAN
        // =============================================

        Route::get(
            '/balasan/{idPesan}/ubah',
            [UlasanWisataController::class, 'formUbahBalasan']
        )
            ->whereNumber('idPesan')
            ->name('balasan.form-ubah');

        Route::put(
            '/balasan/{idPesan}',
            [UlasanWisataController::class, 'ubahBalasan']
        )
            ->whereNumber('idPesan')
            ->name('balasan.ubah');

        // =============================================
        // DELETE BALASAN
        // =============================================

        Route::delete(
            '/balasan/{idPesan}',
            [UlasanWisataController::class, 'hapusBalasan']
        )
            ->whereNumber('idPesan')
            ->name('balasan.hapus');

    });


// =====================================================
// UC-05 DAN UC-06 — NOTIFIKASI ULASAN WISATA
// =====================================================