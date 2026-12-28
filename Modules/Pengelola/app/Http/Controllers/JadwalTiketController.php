<?php

namespace Modules\Pengelola\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\DestinationTicket;
use App\Models\M_JadwalTiket;
use App\Models\M_Pengelola;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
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
    ): DestinationTicket {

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

    // Menampilkan daftar jadwal operasional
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

        $hariOperasional = M_JadwalTiket::HARI_OPERASIONAL;

        $jadwalPerHari = $daftarJadwal
            ->keyBy('hari_operasional');

        // Mengelompokkan jadwal berdasarkan periode tanggal
        $jadwalPerPeriode = $daftarJadwal->groupBy(
            function ($jadwal) {

                if (
                    !$jadwal->tanggal_mulai
                    || !$jadwal->tanggal_berakhir
                ) {
                    return 'Jadwal Lama';
                }

                return $jadwal->tanggal_mulai->format('Y-m-d')
                    . ' sampai '
                    . $jadwal->tanggal_berakhir->format('Y-m-d');
            }
        );

        $statistik = [
            'hari_buka' => $jadwalPerHari->count(),

            'hari_tutup' => 7 - $jadwalPerHari->count(),

            // Dipertahankan sementara untuk kompatibilitas view lama.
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
            'jadwalPerPeriode',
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

    // Menghasilkan tanggal sesuai hari operasional
    private function getTanggalOperasional(
        array $data
    ): array {

        $tanggalMulai = CarbonImmutable::parse(
            $data['tanggal_mulai'],
            'Asia/Jakarta'
        )->startOfDay();

        $tanggalBerakhir = CarbonImmutable::parse(
            $data['tanggal_berakhir'],
            'Asia/Jakarta'
        )->startOfDay();

        $hasil = [];

        for (
            $tanggal = $tanggalMulai;
            $tanggal->lessThanOrEqualTo($tanggalBerakhir);
            $tanggal = $tanggal->addDay()
        ) {

            $hari = M_JadwalTiket::HARI_OPERASIONAL[
                $tanggal->dayOfWeekIso - 1
            ];

            if (
                in_array(
                    $hari,
                    $data['hari_operasional'],
                    true
                )
            ) {
                $hasil[$hari] = $tanggal->toDateString();
            }
        }

        return $hasil;
    }

    // Memvalidasi data jadwal operasional
    private function validasiDataJadwal(
        Request $request
    ): array {

        $hariIni = CarbonImmutable::now(
            'Asia/Jakarta'
        )->toDateString();

        $data = $request->validate([

            'tanggal_mulai' => [
                'required',
                'date_format:Y-m-d',
                'after_or_equal:' . $hariIni,
            ],

            'tanggal_berakhir' => [
                'required',
                'date_format:Y-m-d',
                'after_or_equal:tanggal_mulai',
            ],

            'hari_operasional' => [
                'required',
                'array',
                'min:1',
                'max:7',
            ],

            'hari_operasional.*' => [
                'required',
                'distinct',
                Rule::in(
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

            'kuota_tiket' => [
                'required',
                'integer',
                'min:1',
                'max:1000000',
            ],

        ], [

            'tanggal_mulai.required' =>
                'Tanggal mulai wajib diisi.',

            'tanggal_mulai.after_or_equal' =>
                'Tanggal mulai tidak boleh sebelum hari ini.',

            'tanggal_berakhir.required' =>
                'Tanggal berakhir wajib diisi.',

            'tanggal_berakhir.after_or_equal' =>
                'Tanggal berakhir tidak boleh sebelum tanggal mulai.',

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

            'kuota_tiket.required' =>
                'Kuota tiket wajib diisi.',

            'kuota_tiket.integer' =>
                'Kuota tiket harus berupa bilangan bulat.',

            'kuota_tiket.min' =>
                'Kuota tiket minimal 1 tiket.',

            'kuota_tiket.max' =>
                'Kuota tiket maksimal 1.000.000 tiket.',

        ]);

        $tanggalMulai = CarbonImmutable::parse(
            $data['tanggal_mulai'],
            'Asia/Jakarta'
        );

        $tanggalBerakhir = CarbonImmutable::parse(
            $data['tanggal_berakhir'],
            'Asia/Jakarta'
        );

        // Maksimal tujuh hari termasuk tanggal mulai
        if (
            $tanggalBerakhir->greaterThan(
                $tanggalMulai->addDays(6)
            )
        ) {

            throw ValidationException::withMessages([
                'tanggal_berakhir' =>
                    'Periode jadwal maksimal 7 hari kalender.',
            ]);
        }

        // Hari yang dipilih harus berada dalam periode
        $tanggalOperasional = $this->getTanggalOperasional(
            $data
        );

        if (
            count($tanggalOperasional)
            !== count($data['hari_operasional'])
        ) {

            throw ValidationException::withMessages([
                'hari_operasional' =>
                    'Hari operasional harus berada dalam '
                    . 'periode tanggal yang dipilih.',
            ]);
        }

        // Jadwal tidak boleh sudah melewati jam tutup
        $sekarang = CarbonImmutable::now('Asia/Jakarta');

        foreach ($tanggalOperasional as $tanggal) {

            $waktuTutup = CarbonImmutable::parse(
                $tanggal,
                'Asia/Jakarta'
            )->setTimeFromTimeString(
                $data['jam_tutup']
            );

            if (
                $waktuTutup->lessThanOrEqualTo($sekarang)
            ) {

                throw ValidationException::withMessages([
                    'jam_tutup' =>
                        'Jadwal tanggal ' . $tanggal
                        . ' sudah melewati jam operasional.',
                ]);
            }
        }

        $data['kuota_tiket'] = (int) $data['kuota_tiket'];

        return $data;
    }

    // Memeriksa duplikasi tanggal operasional
    private function validasiDuplikasiJamDanKuota(
        int $idTiketDestinasi,
        array $data,
        ?int $idJadwal = null
    ): void {

        $tanggalBaru = array_values(
            $this->getTanggalOperasional($data)
        );

        $daftarJadwal = M_JadwalTiket::where(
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
            ->get();

        foreach ($daftarJadwal as $jadwal) {

            // Memeriksa jadwal lama berdasarkan tanggal kunjungan
            if (
                !$jadwal->tanggal_mulai
                || !$jadwal->tanggal_berakhir
            ) {

                $tanggalDuplikat = DB::table(
                    'destination_ticket_schedules'
                )
                    ->where(
                        'destination_ticket_id',
                        $idTiketDestinasi
                    )
                    ->where(
                        'id_jadwal',
                        $jadwal->id_jadwal
                    )
                    ->whereIn(
                        'visit_date',
                        $tanggalBaru
                    )
                    ->pluck('visit_date')
                    ->toArray();

                if (!empty($tanggalDuplikat)) {

                    throw ValidationException::withMessages([
                        'hari_operasional' =>
                            'Jadwal tanggal '
                            . implode(', ', $tanggalDuplikat)
                            . ' sudah tersedia.',
                    ]);
                }

                continue;
            }

            $tanggalLama = array_values(
                $this->getTanggalOperasional([
                    'tanggal_mulai' =>
                        $jadwal->tanggal_mulai->format('Y-m-d'),

                    'tanggal_berakhir' =>
                        $jadwal->tanggal_berakhir->format('Y-m-d'),

                    'hari_operasional' => [
                        $jadwal->hari_operasional
                    ],
                ])
            );

            $tanggalDuplikat = array_intersect(
                $tanggalBaru,
                $tanggalLama
            );

            if (!empty($tanggalDuplikat)) {

                throw ValidationException::withMessages([
                    'hari_operasional' =>
                        'Jadwal tanggal '
                        . implode(', ', $tanggalDuplikat)
                        . ' sudah tersedia.',
                ]);
            }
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

        $hariOperasional = M_JadwalTiket::HARI_OPERASIONAL;

        // Hari dapat digunakan kembali pada periode berbeda
        $hariTerpakai = [];

        $hariTersedia = $hariOperasional;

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

        $data = $this->validasiDataJadwal($request);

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

                    'tanggal_mulai' =>
                        $data['tanggal_mulai'],

                    'tanggal_berakhir' =>
                        $data['tanggal_berakhir'],

                    'jam_buka' =>
                        $data['jam_buka'],

                    'jam_tutup' =>
                        $data['jam_tutup'],

                    // Satu kuota tiket tanpa kategori usia.
                    // Kolom lama dipertahankan untuk kompatibilitas.
                    'kuota_dewasa' =>
                        $data['kuota_tiket'],

                    'kuota_anak' => 0,
                ]);
            }

            // Sinkronisasi jadwal sesuai periode
            app(JadwalTiketService::class)
                ->sinkronisasiJadwal($tiketDestinasi);

        }, 3);

        if ($request->is('api/pengelola/jadwal-tiket/*')) {
            return response()->json([
                'message' => 'Jadwal tiket berhasil ditambahkan.',
            ]);
        }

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

        $hariTerpakai = [];

        $hariTersedia = $hariOperasional;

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

    // Validasi perubahan terhadap pemesanan
    private function validasiPerubahanHariJamDanKuota(
        DestinationTicket $tiketDestinasi,
        M_JadwalTiket $jadwal,
        array $data
    ): void {

        $tanggalOperasional = array_values(
            $this->getTanggalOperasional($data)
        );

        $adaPerubahan =
            $jadwal->hari_operasional
                !== $data['hari_operasional'][0]

            || $jadwal->tanggal_mulai?->format('Y-m-d')
                !== $data['tanggal_mulai']

            || $jadwal->tanggal_berakhir?->format('Y-m-d')
                !== $data['tanggal_berakhir']

            || substr($jadwal->jam_buka, 0, 5)
                !== $data['jam_buka']

            || substr($jadwal->jam_tutup, 0, 5)
                !== $data['jam_tutup']

            || (int) $jadwal->total_kuota
                !== (int) $data['kuota_tiket'];

        if (!$adaPerubahan) {
            return;
        }

        $daftarKunjungan = $tiketDestinasi
            ->schedules()
            ->where('id_jadwal', $jadwal->id_jadwal)
            ->lockForUpdate()
            ->get();

        foreach ($daftarKunjungan as $kunjungan) {

            $memilikiRiwayat =
                $kunjungan->bookings()->exists()
                || $kunjungan->remaining_quota
                    < $kunjungan->quota;

            if (!$memilikiRiwayat) {
                continue;
            }

            $tanggal = $kunjungan
                ->visit_date
                ->format('Y-m-d');

            $waktuTutup = CarbonImmutable::parse(
                $tanggal,
                'Asia/Jakarta'
            )->setTimeFromTimeString(
                $kunjungan->close_time
            );

            // Riwayat kunjungan yang selesai tidak diubah
            if (
                $waktuTutup->lessThanOrEqualTo(
                    CarbonImmutable::now('Asia/Jakarta')
                )
            ) {
                continue;
            }

            $mengubahKunjungan =
                !in_array(
                    $tanggal,
                    $tanggalOperasional,
                    true
                )

                || substr($kunjungan->open_time, 0, 5)
                    !== $data['jam_buka']

                || substr($kunjungan->close_time, 0, 5)
                    !== $data['jam_tutup']

                || (int) $kunjungan->quota
                    !== (int) $data['kuota_tiket'];

            if ($mengubahKunjungan) {

                throw ValidationException::withMessages([
                    'jadwal' =>
                        'Jadwal tanggal ' . $tanggal
                        . ' memiliki pemesanan atau kuota '
                        . 'yang sudah digunakan.',
                ]);
            }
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

            // Pertahankan penyimpanan lama apabila total
            // kuota tidak berubah.
            $kuotaDewasa = (int) $jadwal->kuota_dewasa;
            $kuotaAnak = (int) $jadwal->kuota_anak;

            if (
                (int) $jadwal->total_kuota
                !== (int) $data['kuota_tiket']
            ) {
                $kuotaDewasa = $data['kuota_tiket'];
                $kuotaAnak = 0;
            }

            $jadwal->update([

                'hari_operasional' =>
                    $data['hari_operasional'][0],

                'tanggal_mulai' =>
                    $data['tanggal_mulai'],

                'tanggal_berakhir' =>
                    $data['tanggal_berakhir'],

                'jam_buka' =>
                    $data['jam_buka'],

                'jam_tutup' =>
                    $data['jam_tutup'],

                'kuota_dewasa' => $kuotaDewasa,

                'kuota_anak' => $kuotaAnak,
            ]);

            app(JadwalTiketService::class)
                ->sinkronisasiJadwal($tiketDestinasi);

        }, 3);

        if ($request->is('api/pengelola/jadwal-tiket/*')) {
            return response()->json([
                'message' => 'Jadwal tiket berhasil diperbarui.',
            ]);
        }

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

        // Destinasi dipublikasikan wajib memiliki jadwal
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

        $daftarKunjungan = $tiketDestinasi
            ->schedules()
            ->where('id_jadwal', $jadwal->id_jadwal)
            ->get();

        $memilikiRiwayat = false;

        $sekarang = CarbonImmutable::now(
            'Asia/Jakarta'
        );

        foreach ($daftarKunjungan as $kunjungan) {

            $pemesanan = $kunjungan->bookings();

            $adaPemesanan = (clone $pemesanan)->exists();

            if (
                !$adaPemesanan
                && $kunjungan->remaining_quota
                    < $kunjungan->quota
            ) {

                throw ValidationException::withMessages([
                    'jadwal' =>
                        'Jadwal memiliki kuota yang sudah digunakan '
                        . 'dan perlu diperiksa terlebih dahulu.',
                ]);
            }

            if ($adaPemesanan) {

                $memilikiRiwayat = true;
            }

            $waktuTutup = CarbonImmutable::parse(
                $kunjungan->visit_date->format('Y-m-d'),
                'Asia/Jakarta'
            )->setTimeFromTimeString(
                $kunjungan->close_time
            );

            $memilikiPemesananPending = (clone $pemesanan)
                ->where('status', 'PENDING')
                ->exists();

            $memilikiPemesananPaid = (clone $pemesanan)
                ->where('status', 'PAID')
                ->exists();

            if (
                $memilikiPemesananPending
                || (
                    $memilikiPemesananPaid
                    && $waktuTutup->greaterThan($sekarang)
                )
            ) {

                throw ValidationException::withMessages([
                    'jadwal' =>
                        'Jadwal tidak dapat dihapus karena '
                        . 'masih memiliki pemesanan aktif.',
                ]);
            }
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

            $tiketDestinasi
                ->schedules()
                ->where('id_jadwal', $jadwal->id_jadwal)
                ->lockForUpdate()
                ->get();

            // Memeriksa kembali persyaratan penghapusan
            $informasiDampak =
                $this->validasiPersyaratanPenghapusan(
                    $tiketDestinasi,
                    $jadwal
                );

            // Menangani jadwal kunjungan terkait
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

        if ($request->is('api/pengelola/jadwal-tiket/*')) {
            return response()->json([
                'message' => 'Jadwal tiket berhasil dihapus.',
            ]);
        }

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