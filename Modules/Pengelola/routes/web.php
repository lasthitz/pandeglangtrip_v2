<?php

use Illuminate\Support\Facades\Route;
use Modules\Pengelola\Http\Controllers\DashboardController;
use Modules\Pengelola\Http\Controllers\TiketDestinasiController;
use Modules\Pengelola\Http\Controllers\DashboardTiketController;


// Dashboard khusus pengelola tiket destinasi
Route::get('/pengelola/dashboard', DashboardTiketController::class)
    ->middleware(['auth', 'role:pengelola'])
    ->name('pengelola.dashboard');

Route::middleware(['auth', 'role:pengelola'])
    ->prefix('pengelola/tiket-destinasi')
    ->name('pengelola.tiket-destinasi.')
    ->controller(TiketDestinasiController::class)
    ->group(function () {

        // Read — Daftar destinasi
        Route::get('/', 'ambilDaftarTiketDestinasi')
            ->name('index');

        // Create — Formulir penambahan
        Route::get('/tambah', 'tambahTiketDestinasi')
            ->name('tambah');

        // Create — Simpan Draft
        Route::post('/', 'simpanDraft')
            ->name('simpan');

        // Read — Detail destinasi
        Route::get('/{idTiket}', 'ambilDetailTiketDestinasi')
            ->whereNumber('idTiket')
            ->name('detail');

        // Update — Formulir perubahan
        Route::get('/{idTiket}/ubah/{bagian}', 'formulirPerubahan')
            ->whereNumber('idTiket')
            ->whereIn('bagian', ['informasi', 'tiket'])
            ->name('ubah');

        // Update — Simpan perubahan
        Route::put('/{idTiket}/ubah/{bagian}', 'ubahTiketDestinasi')
            ->whereNumber('idTiket')
            ->whereIn('bagian', ['informasi', 'tiket'])
            ->name('update');

        // Publikasi destinasi
        Route::patch('/{idTiket}/publikasikan', 'publikasikanTiketDestinasi')
            ->whereNumber('idTiket')
            ->name('publikasikan');

        // Nonaktifkan destinasi
        Route::patch('/{idTiket}/nonaktifkan', 'nonaktifkanTiketDestinasi')
            ->whereNumber('idTiket')
            ->name('nonaktifkan');

        // Aktifkan kembali destinasi
        Route::patch('/{idTiket}/aktifkan-kembali', 'aktifkanKembaliTiketDestinasi')
            ->whereNumber('idTiket')
            ->name('aktifkan-kembali');

        // Delete — Konfirmasi penghapusan
        Route::get('/{idTiket}/hapus', 'konfirmasiPenghapusan')
            ->whereNumber('idTiket')
            ->name('konfirmasi-hapus');

        // Delete — Proses penghapusan
        Route::delete('/{idTiket}', 'hapusTiketDestinasi')
            ->whereNumber('idTiket')
            ->name('hapus');
    });

    // Akses media destinasi dengan validasi status dan kepemilikan
Route::get(
    '/media/tiket-destinasi/{idTiket}/{jenis}',
    [TiketDestinasiController::class, 'tampilkanMedia']
)
    ->whereNumber('idTiket')
    ->whereIn('jenis', ['foto', 'video'])
    ->name('tiket-destinasi.media');