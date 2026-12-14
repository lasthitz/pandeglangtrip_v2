<?php

namespace Modules\Pengelola\Services;

use App\Models\DestinationTicket;
use App\Models\M_JadwalTiket;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class JadwalTiketService
{
    private const RENTANG_HARI = 90;

    private const DAFTAR_HARI = [
        1 => 'Senin',
        2 => 'Selasa',
        3 => 'Rabu',
        4 => 'Kamis',
        5 => 'Jumat',
        6 => 'Sabtu',
        7 => 'Minggu',
    ];

    // Sinkronisasi jadwal operasional dan jadwal kunjungan
    public function sinkronisasiJadwal(
        DestinationTicket $tiketDestinasi
    ): int {

        return DB::transaction(function () use (
            $tiketDestinasi
        ) {

            $destinasi = DestinationTicket::query()
                ->lockForUpdate()
                ->findOrFail($tiketDestinasi->id);

            $daftarJadwal = $destinasi
                ->jadwalTiket()
                ->get()
                ->keyBy('hari_operasional');

            $sekarang = CarbonImmutable::now('Asia/Jakarta');

            $tanggalAwal = $sekarang->startOfDay();

            $jumlahDibuat = 0;

            // Memeriksa jadwal kunjungan yang sudah terbentuk
            $jadwalKunjungan = $destinasi
                ->schedules()
                ->whereNotNull('id_jadwal')
                ->whereDate(
                    'visit_date',
                    '>=',
                    $tanggalAwal->toDateString()
                )
                ->lockForUpdate()
                ->get();

            foreach ($jadwalKunjungan as $kunjungan) {

                $tanggal = CarbonImmutable::parse(
                    $kunjungan->visit_date->format('Y-m-d'),
                    'Asia/Jakarta'
                );

                $namaHari = self::DAFTAR_HARI[
                    $tanggal->dayOfWeekIso
                ];

                $jadwal = $daftarJadwal->get($namaHari);

                // Memeriksa apakah jadwal sudah tidak berlaku
                if (
                    !$jadwal
                    || (int) $jadwal->id_jadwal
                        !== (int) $kunjungan->id_jadwal
                ) {

                    if ($kunjungan->bookings()->exists()) {

                        throw ValidationException::withMessages([
                            'jadwal' =>
                                'Jadwal memiliki riwayat pemesanan '
                                . 'sehingga perubahan tidak dapat dilakukan.',
                        ]);
                    }

                    $kunjungan->delete();

                    continue;
                }

                $kuotaDewasa = (int) $jadwal->kuota_dewasa;

                $kuotaAnak = (int) $jadwal->kuota_anak;

                $totalKuota = $kuotaDewasa + $kuotaAnak;

                $adaPerubahan =
                    substr($kunjungan->open_time, 0, 5)
                        !== substr($jadwal->jam_buka, 0, 5)
                    || substr($kunjungan->close_time, 0, 5)
                        !== substr($jadwal->jam_tutup, 0, 5)
                    || (int) $kunjungan->kuota_dewasa
                        !== $kuotaDewasa
                    || (int) $kunjungan->kuota_anak
                        !== $kuotaAnak
                    || (int) $kunjungan->quota
                        !== $totalKuota;

                if (!$adaPerubahan) {
                    continue;
                }

                // Melindungi jadwal yang memiliki pemesanan
                if (
                    $kunjungan->bookings()->exists()
                    || $kunjungan->remaining_quota
                        < $kunjungan->quota
                ) {

                    throw ValidationException::withMessages([
                        'jadwal' =>
                            'Jadwal kunjungan memiliki pemesanan '
                            . 'atau kuota yang sudah digunakan.',
                    ]);
                }

                // Memperbarui jadwal tanpa pemesanan
                $kunjungan->update([

                    'open_time' => $jadwal->jam_buka,

                    'close_time' => $jadwal->jam_tutup,

                    'quota' => $totalKuota,

                    'remaining_quota' => $totalKuota,

                    'kuota_dewasa' => $kuotaDewasa,

                    'kuota_anak' => $kuotaAnak,

                    'sisa_kuota_dewasa' => $kuotaDewasa,

                    'sisa_kuota_anak' => $kuotaAnak,

                ]);
            }

            // Membentuk jadwal kunjungan yang belum tersedia
            for (
                $i = 0;
                $i < self::RENTANG_HARI;
                $i++
            ) {

                $tanggal = $tanggalAwal->addDays($i);

                $namaHari = self::DAFTAR_HARI[
                    $tanggal->dayOfWeekIso
                ];

                $jadwal = $daftarJadwal->get($namaHari);

                if (!$jadwal) {
                    continue;
                }

                $waktuTutup = $tanggal
                    ->setTimeFromTimeString(
                        $jadwal->jam_tutup
                    );

                if (
                    $waktuTutup->lessThanOrEqualTo(
                        $sekarang
                    )
                ) {
                    continue;
                }

                $jadwalSudahAda = $destinasi
                    ->schedules()
                    ->whereDate(
                        'visit_date',
                        $tanggal->toDateString()
                    )
                    ->exists();

                if ($jadwalSudahAda) {
                    continue;
                }

                $kuotaDewasa = (int) $jadwal->kuota_dewasa;

                $kuotaAnak = (int) $jadwal->kuota_anak;

                $totalKuota = $kuotaDewasa + $kuotaAnak;

                if (
                    $totalKuota <= 0
                    || $jadwal->jam_buka >= $jadwal->jam_tutup
                ) {
                    continue;
                }

                $destinasi->schedules()->create([

                    'id_jadwal' => $jadwal->id_jadwal,

                    'visit_date' => $tanggal->toDateString(),

                    'open_time' => $jadwal->jam_buka,

                    'close_time' => $jadwal->jam_tutup,

                    'quota' => $totalKuota,

                    'remaining_quota' => $totalKuota,

                    'kuota_dewasa' => $kuotaDewasa,

                    'kuota_anak' => $kuotaAnak,

                    'sisa_kuota_dewasa' => $kuotaDewasa,

                    'sisa_kuota_anak' => $kuotaAnak,

                    'is_active' => true,

                ]);

                $jumlahDibuat++;
            }

            return $jumlahDibuat;

        }, 3);
    }

    // Menyiapkan penghapusan jadwal kunjungan terkait
    public function hapusJadwalKunjungan(
        DestinationTicket $tiketDestinasi,
        M_JadwalTiket $jadwal,
        bool $softDelete
    ): void {

        $daftarKunjungan = $tiketDestinasi
            ->schedules()
            ->where('id_jadwal', $jadwal->id_jadwal)
            ->lockForUpdate()
            ->get();

        foreach ($daftarKunjungan as $kunjungan) {

            if ($kunjungan->bookings()->exists()) {

                if (!$softDelete) {

                    throw ValidationException::withMessages([
                        'jadwal' =>
                            'Jadwal memiliki riwayat pemesanan '
                            . 'dan tidak dapat dihapus permanen.',
                    ]);
                }

                // Riwayat dipertahankan
                $kunjungan->update([
                    'is_active' => false,
                ]);

            } else {

                // Jadwal tanpa pemesanan dapat dihapus
                $kunjungan->delete();
            }
        }
    }
}
