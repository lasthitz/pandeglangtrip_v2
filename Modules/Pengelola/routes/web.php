<?php

use Illuminate\Support\Facades\Route;
use Modules\Pengelola\Http\Controllers\CouponController;
use Modules\Pengelola\Http\Controllers\DashboardController;
use Modules\Pengelola\Http\Controllers\TiketDestinasiController;
use Modules\Pengelola\Http\Controllers\DashboardTiketController;
use Modules\Pengelola\Http\Controllers\JadwalTiketController;
use Modules\Pengelola\Http\Controllers\TanggapanUlasanController;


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
    // =====================================================
// UC-06 — MENGELOLA TANGGAPAN ULASAN (CRUD)
// =====================================================

Route::middleware(['auth', 'role:pengelola'])
    ->prefix('pengelola/tanggapan-ulasan')
    ->name('pengelola.tanggapan-ulasan.')
    ->controller(TanggapanUlasanController::class)
    ->group(function () {

        // Read — Daftar ulasan destinasi
        Route::get(
            '/',
            'aksesPengelolaan'
        )->name('index');

        // Pencarian dan filter ulasan
        Route::get(
            '/filter',
            'filterUlasan'
        )->name('filter');

        // Read — Daftar histori ulasan
        Route::get(
            '/histori',
            'daftarHistori'
        )->name('histori');

        // Read — Detail histori ulasan
        Route::get(
            '/histori/{idUlasan}',
            'lihatHistori'
        )
            ->whereNumber('idUlasan')
            ->name('detail-histori');

        // Read — Detail ulasan
        Route::get(
            '/{idUlasan}',
            'lihatUlasan'
        )
            ->whereNumber('idUlasan')
            ->name('detail');

        // Read — Riwayat percakapan
        Route::get(
            '/{idUlasan}/percakapan',
            'lihatTanggapan'
        )
            ->whereNumber('idUlasan')
            ->name('percakapan');

        // Create — Formulir tambah tanggapan
        Route::get(
            '/{idUlasan}/tambah',
            'formulirTambahTanggapan'
        )
            ->whereNumber('idUlasan')
            ->name('tambah');

        // Create — Simpan tanggapan pertama
        Route::post(
            '/{idUlasan}/tanggapan',
            'tambahTanggapan'
        )
            ->whereNumber('idUlasan')
            ->name('simpan');

        // Create — Simpan balasan lanjutan
        Route::post(
            '/{idUlasan}/balasan',
            'tambahBalasan'
        )
            ->whereNumber('idUlasan')
            ->name('balasan');

        // Update — Formulir ubah tanggapan
        Route::get(
            '/pesan/{idPesan}/ubah',
            'formulirUbahTanggapan'
        )
            ->whereNumber('idPesan')
            ->name('ubah');

        // Update — Simpan perubahan tanggapan
        Route::put(
            '/pesan/{idPesan}',
            'ubahTanggapan'
        )
            ->whereNumber('idPesan')
            ->name('update');

        // Delete — Konfirmasi penghapusan
        Route::get(
            '/pesan/{idPesan}/hapus',
            'periksaPenghapusan'
        )
            ->whereNumber('idPesan')
            ->name('konfirmasi-hapus');

        // Delete — Memproses penghapusan tanggapan
        Route::delete(
            '/pesan/{idPesan}',
            'hapusTanggapan'
        )
            ->whereNumber('idPesan')
            ->name('hapus');
    });
// =====================================================
// MODUL DEALS & KUPON DISKON (EBEN)
// =====================================================
Route::middleware(['auth', 'role:pengelola'])->group(function () {
    Route::get('/pengelola/coupons', [CouponController::class, 'index'])->name('pengelola.coupons.index');
    Route::get('/pengelola/coupons/create', [CouponController::class, 'create'])->name('pengelola.coupons.create');
    Route::post('/pengelola/coupons', [CouponController::class, 'store'])->name('pengelola.coupons.store');
    Route::get('/pengelola/coupons/{coupon}/edit', [CouponController::class, 'edit'])->name('pengelola.coupons.edit');
    Route::put('/pengelola/coupons/{coupon}', [CouponController::class, 'update'])->name('pengelola.coupons.update');
    Route::patch('/pengelola/coupons/{coupon}/toggle', [CouponController::class, 'toggle'])->name('pengelola.coupons.toggle');
    Route::delete('/pengelola/coupons/{coupon}', [CouponController::class, 'destroy'])->name('pengelola.coupons.destroy');
});
