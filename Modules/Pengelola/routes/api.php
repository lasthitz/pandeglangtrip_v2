<?php

use Illuminate\Support\Facades\Route;
use Modules\Pengelola\Http\Controllers\DashboardTiketController;
use Modules\Pengelola\Http\Controllers\TiketDestinasiController;
use Modules\Pengelola\Http\Controllers\JadwalTiketController;
use Modules\Pengelola\Http\Controllers\JadwalTiketApiController;

// REST API Dashboard Pengelola
Route::middleware('auth:sanctum')
    ->prefix('pengelola')
    ->group(function () {

        Route::get('dashboard', [
            DashboardTiketController::class,
            'api'
        ])->name('pengelola.dashboard');

            // REST API daftar tiket destinasi
    Route::get('tiket-destinasi', [
        TiketDestinasiController::class,
        'apiDaftarTiketDestinasi',
    ])->name('pengelola.tiket-destinasi.index');

    // REST API detail tiket destinasi
    Route::get('tiket-destinasi/{idTiket}', [
        TiketDestinasiController::class,
        'apiDetailTiketDestinasi',
    ])
        ->whereNumber('idTiket')
        ->name('pengelola.tiket-destinasi.detail');

    // REST API simpan draft tiket destinasi
    Route::post('tiket-destinasi', [
        TiketDestinasiController::class,
        'simpanDraft',
    ])->name('pengelola.tiket-destinasi.store');

    // REST API mengubah informasi destinasi atau tiket
Route::post('tiket-destinasi/{idTiket}/ubah/{bagian}', [
    TiketDestinasiController::class,
    'ubahTiketDestinasi',
])
    ->whereNumber('idTiket')
    ->whereIn('bagian', ['informasi', 'tiket'])
    ->name('pengelola.tiket-destinasi.update');

    // REST API publikasi tiket destinasi
Route::post('tiket-destinasi/{idTiket}/publikasikan', [
    TiketDestinasiController::class,
    'publikasikanTiketDestinasi',
])
    ->whereNumber('idTiket')
    ->name('pengelola.tiket-destinasi.publish');

    // REST API menonaktifkan destinasi
Route::post('tiket-destinasi/{idTiket}/nonaktifkan', [
    TiketDestinasiController::class,
    'nonaktifkanTiketDestinasi',
])
    ->whereNumber('idTiket')
    ->name('pengelola.tiket-destinasi.deactivate');

// REST API mengaktifkan kembali destinasi
Route::post('tiket-destinasi/{idTiket}/aktifkan-kembali', [
    TiketDestinasiController::class,
    'aktifkanKembaliTiketDestinasi',
])
    ->whereNumber('idTiket')
    ->name('pengelola.tiket-destinasi.reactivate');

    // REST API konfirmasi penghapusan destinasi
Route::get('tiket-destinasi/{idTiket}/konfirmasi-hapus', [
    TiketDestinasiController::class,
    'konfirmasiPenghapusan',
])
    ->whereNumber('idTiket')
    ->name('pengelola.tiket-destinasi.confirm-delete');

// REST API menghapus destinasi
Route::delete('tiket-destinasi/{idTiket}', [
    TiketDestinasiController::class,
    'hapusTiketDestinasi',
])
    ->whereNumber('idTiket')
    ->name('pengelola.tiket-destinasi.delete');

    // REST API akses foto dan video destinasi
Route::get('tiket-destinasi/{idTiket}/media/{jenis}', [
    TiketDestinasiController::class,
    'apiMediaTiketDestinasi',
])
    ->whereNumber('idTiket')
    ->whereIn('jenis', ['foto', 'video'])
    ->name('pengelola.tiket-destinasi.media');
    
    });

    // =====================================================
// REST API UC-04 — KELOLA JADWAL TIKET
// =====================================================

Route::middleware('auth:sanctum')
    ->prefix('pengelola/jadwal-tiket')
    ->name('pengelola.jadwal-tiket.')
    ->group(function () {

        // Daftar destinasi milik pengelola
        Route::get('/', [
            JadwalTiketApiController::class,
            'index',
        ])->name('index');

        // Daftar periode dan jadwal
        Route::get('/{idTiketDestinasi}', [
            JadwalTiketApiController::class,
            'daftar',
        ])
            ->whereNumber('idTiketDestinasi')
            ->name('jadwal');

        // Tambah jadwal
        Route::post('/{idTiketDestinasi}', [
            JadwalTiketController::class,
            'tambahJadwal',
        ])
            ->whereNumber('idTiketDestinasi')
            ->name('simpan');

        // Detail jadwal
        Route::get('/{idTiketDestinasi}/{idJadwal}', [
            JadwalTiketApiController::class,
            'detail',
        ])
            ->whereNumber('idTiketDestinasi')
            ->whereNumber('idJadwal')
            ->name('detail');

        // Ubah jadwal
        Route::put('/{idTiketDestinasi}/{idJadwal}', [
            JadwalTiketController::class,
            'ubahJadwal',
        ])
            ->whereNumber('idTiketDestinasi')
            ->whereNumber('idJadwal')
            ->name('update');

        // Konfirmasi penghapusan
        Route::get(
            '/{idTiketDestinasi}/{idJadwal}/konfirmasi-hapus',
            [
                JadwalTiketApiController::class,
                'konfirmasiHapus',
            ]
        )
            ->whereNumber('idTiketDestinasi')
            ->whereNumber('idJadwal')
            ->name('konfirmasi-hapus');

        // Hapus jadwal
        Route::delete('/{idTiketDestinasi}/{idJadwal}', [
            JadwalTiketController::class,
            'hapusJadwal',
        ])
            ->whereNumber('idTiketDestinasi')
            ->whereNumber('idJadwal')
            ->name('hapus');

    });

// =====================================================
// UC06 - REST API TANGGAPAN ULASAN PENGELOLA
// =====================================================

\Illuminate\Support\Facades\Route::middleware('auth:sanctum')
    ->prefix('pengelola/tanggapan-ulasan')
    ->name('pengelola.tanggapan-ulasan.')
    ->controller(
        \Modules\Pengelola\Http\Controllers\TanggapanUlasanApiController::class
    )
    ->group(function () {

        // Daftar ulasan.
        Route::get(
            '/',
            'indexApi'
        )->name('index');

        // Pencarian dan filter.
        Route::get(
            '/filter',
            'indexApi'
        )->name('filter');

        // Daftar histori.
        Route::get(
            '/histori',
            'historiApi'
        )->name('histori');

        // Detail histori.
        Route::get(
            '/histori/{idUlasan}',
            'detailHistoriApi'
        )
            ->whereNumber('idUlasan')
            ->name('detail-histori');

        // Mengambil foto dan video ulasan.
        Route::get(
            '/media/{idMedia}',
            'mediaApi'
        )
            ->whereNumber('idMedia')
            ->name('media');

        // Konfirmasi penghapusan tanggapan.
        Route::get(
            '/pesan/{idPesan}/konfirmasi-hapus',
            'konfirmasiHapusApi'
        )
            ->whereNumber('idPesan')
            ->name('konfirmasi-hapus');

        // Detail ulasan.
        Route::get(
            '/{idUlasan}',
            'detailApi'
        )
            ->whereNumber('idUlasan')
            ->name('detail');

        // Percakapan ulasan.
        Route::get(
            '/{idUlasan}/percakapan',
            'detailApi'
        )
            ->whereNumber('idUlasan')
            ->name('percakapan');

    });


// =====================================================
// UC06 - REST API CRUD TANGGAPAN ULASAN
// =====================================================

Route::middleware('auth:sanctum')
    ->prefix('pengelola/tanggapan-ulasan')
    ->name('pengelola.tanggapan-ulasan.')
    ->controller(
        \Modules\Pengelola\Http\Controllers\TanggapanUlasanApiController::class
    )
    ->group(function () {

        // Mengirim tanggapan pertama.
        Route::post(
            '/{idUlasan}/tanggapan',
            'tambahTanggapan'
        )
            ->whereNumber('idUlasan')
            ->name('tambah-tanggapan');

        // Mengirim balasan lanjutan.
        Route::post(
            '/{idUlasan}/balasan',
            'tambahBalasan'
        )
            ->whereNumber('idUlasan')
            ->name('tambah-balasan');

        // Mengubah tanggapan atau balasan.
        Route::put(
            '/pesan/{idPesan}',
            'ubahTanggapan'
        )
            ->whereNumber('idPesan')
            ->name('ubah-tanggapan');

        // Menghapus tanggapan atau balasan.
        Route::delete(
            '/pesan/{idPesan}',
            'hapusTanggapan'
        )
            ->whereNumber('idPesan')
            ->name('hapus-tanggapan');

    });