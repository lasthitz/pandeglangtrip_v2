<?php

use Illuminate\Support\Facades\Route;
use Modules\Pengelola\Http\Controllers\DashboardController;
use Modules\Pengelola\Http\Controllers\TiketDestinasiController;
use Modules\Pengelola\Http\Controllers\DashboardTiketController;
use Modules\Pengelola\Http\Controllers\JadwalTiketController;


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

// =====================================================
// UC-04 — MENGELOLA JADWAL TIKET (CRUD)
// =====================================================

Route::middleware(['auth', 'role:pengelola'])
    ->prefix('pengelola/jadwal-tiket')
    ->name('pengelola.jadwal-tiket.')
    ->controller(JadwalTiketController::class)
    ->group(function () {

        // Read — Daftar tiket destinasi
        Route::get(
            '/',
            'getDaftarTiketDestinasi'
        )->name('index');

        // Read — Daftar jadwal mingguan
        Route::get(
            '/{idTiketDestinasi}',
            'getDaftarJadwal'
        )
            ->whereNumber('idTiketDestinasi')
            ->name('jadwal');

        // Create — Formulir tambah jadwal
        Route::get(
            '/{idTiketDestinasi}/tambah',
            'formulirTambahJadwal'
        )
            ->whereNumber('idTiketDestinasi')
            ->name('tambah');

        // Create — Menyimpan jadwal
        Route::post(
            '/{idTiketDestinasi}',
            'tambahJadwal'
        )
            ->whereNumber('idTiketDestinasi')
            ->name('simpan');

        // Read — Detail jadwal
        Route::get(
            '/{idTiketDestinasi}/{idJadwal}',
            'lihatDetailJadwal'
        )
            ->whereNumber('idTiketDestinasi')
            ->whereNumber('idJadwal')
            ->name('detail');

        // Update — Formulir perubahan jadwal
        Route::get(
            '/{idTiketDestinasi}/{idJadwal}/ubah',
            'formulirUbahJadwal'
        )
            ->whereNumber('idTiketDestinasi')
            ->whereNumber('idJadwal')
            ->name('ubah');

        // Update — Menyimpan perubahan jadwal
        Route::put(
            '/{idTiketDestinasi}/{idJadwal}',
            'ubahJadwal'
        )
            ->whereNumber('idTiketDestinasi')
            ->whereNumber('idJadwal')
            ->name('update');

        // Delete — Konfirmasi penghapusan
        Route::get(
            '/{idTiketDestinasi}/{idJadwal}/hapus',
            'periksaPenghapusan'
        )
            ->whereNumber('idTiketDestinasi')
            ->whereNumber('idJadwal')
            ->name('konfirmasi-hapus');

        // Delete — Memproses penghapusan
        Route::delete(
            '/{idTiketDestinasi}/{idJadwal}',
            'hapusJadwal'
        )
            ->whereNumber('idTiketDestinasi')
            ->whereNumber('idJadwal')
            ->name('hapus');
    });
