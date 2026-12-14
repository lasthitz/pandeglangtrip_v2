<?php

namespace Modules\Pengelola\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\DestinationTicket;
use App\Models\M_JadwalTiket;
use App\Models\M_Pengelola;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Modules\Pengelola\Services\JadwalTiketService;

class JadwalTiketController extends Controller
{
    // Memeriksa sesi akun pengelola
    private function periksaSesiAkun(Request $request): int
    {
        $user = $request->user();

        abort_unless(
            $user && $user->role === 'pengelola',
            403
        );

        M_Pengelola::where('user_id', $user->id)
            ->where('status_akun', 'approved')
            ->firstOrFail();

        return $user->id;
    }

    // Memvalidasi kepemilikan tiket destinasi
    private function validasiHakAkses(
        Request $request,
        int $idTiketDestinasi
    ): DestinationTicket
    {
        $idPengelola = $this->periksaSesiAkun($request);

        return DestinationTicket::ownedBy($idPengelola)
            ->findOrFail($idTiketDestinasi);
    }


    // Menampilkan daftar tiket destinasi milik pengelola
    public function getDaftarTiketDestinasi(Request $request)
    {
        $idPengelola = $this->periksaSesiAkun($request);

        $daftarTiketDestinasi = DestinationTicket::ownedBy(
            $idPengelola
        )
            ->withCount('jadwalTiket')
            ->latest()
            ->paginate(9);

        return view('pengelola::jadwal-tiket.index', [
            'daftarTiketDestinasi' => $daftarTiketDestinasi,
        ]);
    }

    // Menampilkan daftar jadwal operasional mingguan
    public function getDaftarJadwal(
        Request $request,
        int $idTiketDestinasi
    ) {
        $tiketDestinasi = $this->validasiHakAkses(
            $request,
            $idTiketDestinasi
        );

        $daftarJadwal = M_JadwalTiket::getDaftarByTiketDestinasi(
            $idTiketDestinasi
        );

        $jadwalPerHari = $daftarJadwal
            ->keyBy('hari_operasional');

        $hariOperasional = M_JadwalTiket::HARI_OPERASIONAL;

        $statistik = [
            'hari_buka' => $jadwalPerHari->count(),

            'hari_tutup' => 7 - $jadwalPerHari->count(),

            'kuota_dewasa' => $daftarJadwal
                ->sum('kuota_dewasa'),

            'kuota_anak' => $daftarJadwal
                ->sum('kuota_anak'),

            'total_kuota' => $daftarJadwal
                ->sum('total_kuota'),
        ];

        return view('pengelola::jadwal-tiket.jadwal', compact(
            'tiketDestinasi',
            'daftarJadwal',
            'jadwalPerHari',
            'hariOperasional',
            'statistik'
        ));
    }

    // Menampilkan detail jadwal tiket
    public function lihatDetailJadwal(
        Request $request,
        int $idTiketDestinasi,
        int $idJadwal
    ) {
        $tiketDestinasi = $this->validasiHakAkses(
            $request,
            $idTiketDestinasi
        );

        $detailJadwal = $tiketDestinasi
            ->jadwalTiket()
            ->findOrFail($idJadwal);

        return view('pengelola::jadwal-tiket.detail', compact(
            'tiketDestinasi',
            'detailJadwal'
        ));
    }


    // Memvalidasi data jadwal operasional
    private function validasiDataJadwal(
        Request $request
    ): array {
        $data = $request->validate([
            'hari_operasional' => [
                'required',
                'array',
                'min:1',
                'max:7',
            ],

            'hari_operasional.*' => [
                'required',
                'distinct',
                \Illuminate\Validation\Rule::in(
                    M_JadwalTiket::HARI_OPERASIONAL
                ),
            ],

            'jam_buka' => [
                'required',
                'date_format:H:i',
            ],

            'jam_tutup' => [
                'required',
                'date_format:H:i',
                'after:jam_buka',
            ],

            'kuota_dewasa' => [
                'required',
                'integer',
                'min:0',
                'max:1000000',
            ],

            'kuota_anak' => [
                'required',
                'integer',
                'min:0',
                'max:1000000',
            ],

        ], [
            'hari_operasional.required' =>
                'Pilih minimal satu hari operasional.',

            'hari_operasional.*.distinct' =>
                'Hari operasional tidak boleh duplikat.',

            'hari_operasional.*.in' =>
                'Hari operasional tidak valid.',

            'jam_buka.required' =>
                'Jam buka wajib diisi.',

            'jam_tutup.required' =>
                'Jam tutup wajib diisi.',

            'jam_tutup.after' =>
                'Jam tutup harus lebih besar dari jam buka.',

            'kuota_dewasa.required' =>
                'Kuota tiket dewasa wajib diisi.',

            'kuota_anak.required' =>
                'Kuota tiket anak wajib diisi.',

            'kuota_dewasa.integer' =>
                'Kuota dewasa harus berupa bilangan bulat.',

            'kuota_anak.integer' =>
                'Kuota anak harus berupa bilangan bulat.',

            'kuota_dewasa.min' =>
                'Kuota dewasa tidak boleh negatif.',

            'kuota_anak.min' =>
                'Kuota anak tidak boleh negatif.',
        ]);

        if (
            (int) $data['kuota_dewasa']
            + (int) $data['kuota_anak'] <= 0
        ) {
            throw ValidationException::withMessages([
                'kuota_dewasa' =>
                    'Minimal salah satu kuota harus lebih dari nol.',
            ]);
        }

        return $data;
    }

    // Memeriksa duplikasi hari operasional
    private function validasiDuplikasiJamDanKuota(
        int $idTiketDestinasi,
        array $data,
        ?int $idJadwal = null
    ): void {

        $hariDuplikat = M_JadwalTiket::where(
            'id_tiket_destinasi',
            $idTiketDestinasi
        )
            ->whereIn(
                'hari_operasional',
                $data['hari_operasional']
            )
            ->when(
                $idJadwal !== null,
                fn ($query) => $query->where(
                    'id_jadwal',
                    '!=',
                    $idJadwal
                )
            )
            ->pluck('hari_operasional');

        if ($hariDuplikat->isNotEmpty()) {
            throw ValidationException::withMessages([
                'hari_operasional' =>
                    'Jadwal hari '
                    . $hariDuplikat->implode(', ')
                    . ' sudah tersedia. Silakan pilih hari lain.',
            ]);
        }
    }

    // Menampilkan formulir tambah jadwal
    public function formulirTambahJadwal(
        Request $request,
        int $idTiketDestinasi
    ) {
        $tiketDestinasi = $this->validasiHakAkses(
            $request,
            $idTiketDestinasi
        );

        $hariTerpakai = $tiketDestinasi
            ->jadwalTiket()
            ->pluck('hari_operasional')
            ->toArray();

        $hariOperasional = M_JadwalTiket::HARI_OPERASIONAL;

        $hariTersedia = array_values(
            array_diff(
                $hariOperasional,
                $hariTerpakai
            )
        );

        return view(
            'pengelola::jadwal-tiket.tambah',
            compact(
                'tiketDestinasi',
                'hariTerpakai',
                'hariOperasional',
                'hariTersedia'
            )
        );
    }

    // Menyimpan jadwal operasional
    public function tambahJadwal(
        Request $request,
        int $idTiketDestinasi
    ) {
        $this->validasiHakAkses(
            $request,
            $idTiketDestinasi
        );

        $data = $this->validasiDataJadwal(
            $request
        );

        DB::transaction(function () use (
            $request,
            $idTiketDestinasi,
            $data
        ) {
            $idPengelola = $this->periksaSesiAkun(
                $request
            );

            $tiketDestinasi = DestinationTicket::ownedBy(
                $idPengelola
            )
                ->lockForUpdate()
                ->findOrFail($idTiketDestinasi);

            $this->validasiDuplikasiJamDanKuota(
                $tiketDestinasi->id,
                $data
            );

            foreach ($data['hari_operasional'] as $hari) {

                M_JadwalTiket::createJadwalPerHari([
                    'id_tiket_destinasi' =>
                        $tiketDestinasi->id,

                    'hari_operasional' => $hari,

                    'jam_buka' =>
                        $data['jam_buka'],

                    'jam_tutup' =>
                        $data['jam_tutup'],

                    'kuota_dewasa' =>
                        $data['kuota_dewasa'],

                    'kuota_anak' =>
                        $data['kuota_anak'],
                ]);
            }

            // Sinkronisasi jadwal kunjungan
            app(JadwalTiketService::class)
                ->sinkronisasiJadwal($tiketDestinasi);

        }, 3);

        return redirect()
            ->route(
                'pengelola.jadwal-tiket.jadwal',
                ['idTiketDestinasi' => $idTiketDestinasi]
            )
            ->with(
                'success',
                'Jadwal tiket berhasil ditambahkan.'
            );
    }

    // Menampilkan formulir perubahan jadwal
    public function formulirUbahJadwal(
        Request $request,
        int $idTiketDestinasi,
        int $idJadwal
    ) {
        $tiketDestinasi = $this->validasiHakAkses(
            $request,
            $idTiketDestinasi
        );

        $detailJadwal = $tiketDestinasi
            ->jadwalTiket()
            ->findOrFail($idJadwal);

        $hariOperasional = M_JadwalTiket::HARI_OPERASIONAL;

        $hariTerpakai = $tiketDestinasi
            ->jadwalTiket()
            ->where('id_jadwal', '!=', $idJadwal)
            ->pluck('hari_operasional')
            ->toArray();

        $hariTersedia = array_values(
            array_diff(
                $hariOperasional,
                $hariTerpakai
            )
        );

        return view(
            'pengelola::jadwal-tiket.ubah',
            compact(
                'tiketDestinasi',
                'detailJadwal',
                'hariOperasional',
                'hariTerpakai',
                'hariTersedia'
            )
        );
    }

    // Validasi dampak perubahan terhadap pemesanan
    private function validasiPerubahanHariJamDanKuota(
        DestinationTicket $tiketDestinasi,
        M_JadwalTiket $jadwal,
        array $data
    ): void {

        $adaPerubahan =
            $jadwal->hari_operasional
                !== $data['hari_operasional'][0]
            || substr($jadwal->jam_buka, 0, 5)
                !== $data['jam_buka']
            || substr($jadwal->jam_tutup, 0, 5)
                !== $data['jam_tutup']
            || $jadwal->kuota_dewasa
                !== (int) $data['kuota_dewasa']
            || $jadwal->kuota_anak
                !== (int) $data['kuota_anak'];

        if (!$adaPerubahan) {
            return;
        }

        // Perlindungan sementara sebelum integrasi
        // jadwal mingguan dengan jadwal kunjungan
        $memilikiPemesananAktif = $tiketDestinasi
            ->bookings()
            ->where(function ($query) {
                $query->where('status', 'PENDING')
                    ->orWhere(function ($query) {
                        $query->where('status', 'PAID')
                            ->whereNotIn(
                                'schedule_id',
                                function ($subquery) {
                                    $subquery->select('id')
                                        ->from(
                                            'destination_ticket_schedules'
                                        )
                                        ->whereDate(
                                            'visit_date',
                                            '<',
                                            today()
                                        );
                                }
                            );
                    });
            })
            ->exists();

        if ($memilikiPemesananAktif) {
            throw ValidationException::withMessages([
                'jadwal' =>
                    'Perubahan jadwal sementara tidak dapat '
                    . 'dilakukan karena destinasi memiliki '
                    . 'pemesanan aktif.',
            ]);
        }
    }

    // Menyimpan perubahan jadwal tiket
    public function ubahJadwal(
        Request $request,
        int $idTiketDestinasi,
        int $idJadwal
    ) {
        $this->validasiHakAkses(
            $request,
            $idTiketDestinasi
        );

        $data = $this->validasiDataJadwal($request);

        // Perubahan hanya untuk satu jadwal
        if (count($data['hari_operasional']) !== 1) {
            throw ValidationException::withMessages([
                'hari_operasional' =>
                    'Pilih satu hari untuk perubahan jadwal.',
            ]);
        }

        DB::transaction(function () use (
            $request,
            $idTiketDestinasi,
            $idJadwal,
            $data
        ) {
            $idPengelola = $this->periksaSesiAkun(
                $request
            );

            $tiketDestinasi = DestinationTicket::ownedBy(
                $idPengelola
            )
                ->lockForUpdate()
                ->findOrFail($idTiketDestinasi);

            $jadwal = $tiketDestinasi
                ->jadwalTiket()
                ->lockForUpdate()
                ->findOrFail($idJadwal);

            $this->validasiDuplikasiJamDanKuota(
                $idTiketDestinasi,
                $data,
                $idJadwal
            );

            $this->validasiPerubahanHariJamDanKuota(
                $tiketDestinasi,
                $jadwal,
                $data
            );

            $jadwal->update([
                'hari_operasional' =>
                    $data['hari_operasional'][0],

                'jam_buka' =>
                    $data['jam_buka'],

                'jam_tutup' =>
                    $data['jam_tutup'],

                'kuota_dewasa' =>
                    $data['kuota_dewasa'],

              'kuota_anak' =>
                    $data['kuota_anak'],
            ]);

            // Sinkronisasi perubahan jadwal kunjungan
            app(JadwalTiketService::class)
                ->sinkronisasiJadwal($tiketDestinasi);

        }, 3);

        return redirect()
            ->route(
                'pengelola.jadwal-tiket.jadwal',
                [
                    'idTiketDestinasi' =>
                        $idTiketDestinasi,
                ]
            )
            ->with(
                'success',
                'Jadwal tiket berhasil diperbarui.'
            );
    }

    // Memeriksa riwayat dan dampak penghapusan jadwal
    private function validasiPersyaratanPenghapusan(
        DestinationTicket $tiketDestinasi,
        M_JadwalTiket $jadwal
    ): array {

        $jumlahJadwalLain = $tiketDestinasi
            ->jadwalTiket()
            ->where(
                'id_jadwal',
                '!=',
                $jadwal->id_jadwal
            )
            ->count();

        // Destinasi yang dipublikasikan wajib memiliki jadwal
        if (
            $tiketDestinasi->isPublished()
            && $jumlahJadwalLain === 0
        ) {
            throw ValidationException::withMessages([
                'jadwal' =>
                    'Jadwal terakhir tidak dapat dihapus. '
                    . 'Nonaktifkan destinasi terlebih dahulu.',
            ]);
        }

        // Pemeriksaan konservatif sebelum integrasi
        // jadwal mingguan dan jadwal kunjungan
        $pemesanan = $tiketDestinasi->bookings();

        $memilikiRiwayat = (clone $pemesanan)
            ->exists();

        $jadwalSelesai = $tiketDestinasi
            ->schedules()
            ->whereDate('visit_date', '<', today())
            ->pluck('id');

        $memilikiPemesananAktif = (clone $pemesanan)
            ->where(function ($query) use ($jadwalSelesai) {

                $query->where('status', 'PENDING')

                    ->orWhere(function ($query) use (
                        $jadwalSelesai
                    ) {
                        $query->where('status', 'PAID')

                            ->where(function ($query) use (
                                $jadwalSelesai
                            ) {
                                $query
                                    ->whereNull('schedule_id')
                                    ->orWhereNull('schedule_type')
                                    ->orWhere(
                                        'schedule_type',
                                        '!=',
                                        'destination_schedule'
                                    )
                                    ->orWhereNotIn(
                                        'schedule_id',
                                        $jadwalSelesai
                                    );
                            });
                    });
            })
            ->exists();

        if ($memilikiPemesananAktif) {
            throw ValidationException::withMessages([
                'jadwal' =>
                    'Jadwal sementara tidak dapat dihapus '
                    . 'karena destinasi memiliki '
                    . 'pemesanan aktif.',
            ]);
        }

        return [
            'memiliki_riwayat' => $memilikiRiwayat,

            'jumlah_jadwal_lain' => $jumlahJadwalLain,

            'metode_penghapusan' => $memilikiRiwayat
                ? 'Soft Delete'
                : 'Hard Delete',
        ];
    }

    // Menampilkan konfirmasi penghapusan jadwal
    public function periksaPenghapusan(
        Request $request,
        int $idTiketDestinasi,
        int $idJadwal
    ) {
        $tiketDestinasi = $this->validasiHakAkses(
            $request,
            $idTiketDestinasi
        );

        $detailJadwal = $tiketDestinasi
            ->jadwalTiket()
            ->findOrFail($idJadwal);

        $informasiDampak =
            $this->validasiPersyaratanPenghapusan(
                $tiketDestinasi,
                $detailJadwal
            );

        return view(
            'pengelola::jadwal-tiket.hapus',
            compact(
                'tiketDestinasi',
                'detailJadwal',
                'informasiDampak'
            )
        );
    }

    // Memproses penghapusan jadwal
    public function hapusJadwal(
        Request $request,
        int $idTiketDestinasi,
        int $idJadwal
    ) {
        $this->validasiHakAkses(
            $request,
            $idTiketDestinasi
        );

        $request->validate([
            'konfirmasi' => 'required|accepted',
        ], [
            'konfirmasi.required' =>
                'Konfirmasi penghapusan wajib diberikan.',

            'konfirmasi.accepted' =>
                'Setujui konfirmasi penghapusan terlebih dahulu.',
        ]);

        DB::transaction(function () use (
            $request,
            $idTiketDestinasi,
            $idJadwal
        ) {
            $idPengelola = $this->periksaSesiAkun(
                $request
            );

            $tiketDestinasi = DestinationTicket::ownedBy(
                $idPengelola
            )
                ->lockForUpdate()
                ->findOrFail($idTiketDestinasi);

            $jadwal = $tiketDestinasi
                ->jadwalTiket()
                ->lockForUpdate()
                ->findOrFail($idJadwal);

            // Memeriksa kembali persyaratan penghapusan
            $informasiDampak =
                $this->validasiPersyaratanPenghapusan(
                    $tiketDestinasi,
                    $jadwal
                );

                // Menangani jadwal kunjungan sebelum penghapusan
            app(JadwalTiketService::class)
                ->hapusJadwalKunjungan(
                    $tiketDestinasi,
                    $jadwal,
                    $informasiDampak['memiliki_riwayat']
                );
                
            if ($informasiDampak['memiliki_riwayat']) {

                $berhasil = $jadwal->softDelete();

            } else {

                $berhasil = $jadwal->hardDelete();
            }

            if (!$berhasil) {
                throw ValidationException::withMessages([
                    'jadwal' =>
                        'Penghapusan jadwal gagal diproses.',
                ]);
            }
        }, 3);

        return redirect()
            ->route(
                'pengelola.jadwal-tiket.jadwal',
                [
                    'idTiketDestinasi' =>
                        $idTiketDestinasi,
                ]
            )
            ->with(
                'success',
                'Jadwal tiket berhasil dihapus.'
            );
    }


}
