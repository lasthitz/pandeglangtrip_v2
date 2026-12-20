<?php

namespace Modules\Pengelola\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\DestinationTicket;
use App\Models\M_Pengelola;
use App\Models\M_UlasanWisata;
use App\Models\M_MediaUlasan;
use App\Models\M_PercakapanUlasan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TanggapanUlasanController extends Controller
{
    // =====================================================
    // VALIDASI SESI AKUN PENGELOLA
    // =====================================================

    private function periksaSesiAkun(
        Request $request
    ): M_Pengelola {

        $pengguna = $request->user();

        abort_unless(
            $pengguna && $pengguna->role === 'pengelola',
            403,
            'Anda tidak memiliki hak akses.'
        );

        return M_Pengelola::where(
            'user_id',
            $pengguna->id
        )
            ->where('status_akun', 'approved')
            ->firstOrFail();
    }

    // =====================================================
    // VALIDASI HAK AKSES ULASAN
    // =====================================================

    private function validasiHakAkses(
        M_Pengelola $pengelola,
        int $idUlasan
    ): M_UlasanWisata {

        $idTiketDestinasi = DestinationTicket::query()
            ->withTrashed()
            ->where('owner_id', $pengelola->user_id)
            ->select('id');

        return M_UlasanWisata::withTrashed()
            ->whereHas('pemesanan', function ($query) use (
                $idTiketDestinasi
            ) {
                $query->where(
                    'bookable_type',
                    'destination'
                )
                    ->whereIn(
                        'bookable_id',
                        $idTiketDestinasi
                    );
            })
            ->where('id_ulasan', $idUlasan)
            ->firstOrFail();
    }

    // =====================================================
    // VALIDASI STATUS ULASAN
    // =====================================================

    private function validasiStatusUlasan(
        M_UlasanWisata $ulasan
    ): void {

        if ($ulasan->trashed()) {

            throw ValidationException::withMessages([
                'ulasan' =>
                    'Ulasan telah dihapus dan hanya dapat dilihat.',
            ]);
        }
    }

    // =====================================================
    // VALIDASI KEPEMILIKAN PESAN
    // =====================================================

    private function validasiKepemilikanPesan(
        M_Pengelola $pengelola,
        M_PercakapanUlasan $pesan
    ): void {

        abort_unless(
            (int) $pesan->id_pengelola ===
                (int) $pengelola->id_pengelola

                && $pesan->id_wisatawan === null,

            403,
            'Anda hanya dapat mengelola tanggapan milik sendiri.'
        );

        $ulasan = $this->validasiHakAkses(
            $pengelola,
            $pesan->id_ulasan
        );

        $this->validasiStatusUlasan($ulasan);
    }

    // =====================================================
    // VALIDASI TEKS TANGGAPAN
    // =====================================================

    private function validasiTeks(
        Request $request
    ): string {

        $teks = $request->input('teks_pesan');

        if (is_string($teks)) {

            $request->merge([
                'teks_pesan' => trim($teks),
            ]);
        }

        $data = $request->validate(
            [
                'teks_pesan' => [
                    'required',
                    'string',
                    'min:1',
                    'max:1000',
                ],
            ],
            [
                'teks_pesan.required' =>
                    'Isi tanggapan tidak boleh kosong.',

                'teks_pesan.string' =>
                    'Tanggapan harus berupa teks.',

                'teks_pesan.max' =>
                    'Tanggapan maksimal 1000 karakter.',
            ]
        );

        return $data['teks_pesan'];
    }

    // =====================================================
    // QUERY ULASAN DESTINASI MILIK PENGELOLA
    // =====================================================

    private function queryUlasanPengelola(
        M_Pengelola $pengelola
    ) {

        $idTiketDestinasi = DestinationTicket::query()
            ->withTrashed()
            ->where('owner_id', $pengelola->user_id)
            ->select('id');

        return M_UlasanWisata::query()
            ->whereHas('pemesanan', function ($query) use (
                $idTiketDestinasi
            ) {

                $query->where(
                    'bookable_type',
                    'destination'
                )
                    ->whereIn(
                        'bookable_id',
                        $idTiketDestinasi
                    );
            });
    }

    // =====================================================
    // STATISTIK ULASAN AKTIF
    // =====================================================

    private function getStatistikUlasan(
        M_Pengelola $pengelola
    ): array {

        $query = $this->queryUlasanPengelola(
            $pengelola
        );

        $ulasan = $query->get([
            'id_ulasan',
            'rating',
            'sentimen',
        ]);

        $statistik = [

            'total_ulasan' => $ulasan->count(),

            'rata_rata_rating' => round(
                $ulasan->avg('rating') ?? 0,
                2
            ),

            'rating_1' =>
                $ulasan->where('rating', 1)->count(),

            'rating_2' =>
                $ulasan->where('rating', 2)->count(),

            'rating_3' =>
                $ulasan->where('rating', 3)->count(),

            'rating_4' =>
                $ulasan->where('rating', 4)->count(),

            'rating_5' =>
                $ulasan->where('rating', 5)->count(),

            'positif' =>
                $ulasan->where(
                    'sentimen',
                    M_UlasanWisata::SENTIMEN_POSITIF
                )->count(),

            'netral' =>
                $ulasan->where(
                    'sentimen',
                    M_UlasanWisata::SENTIMEN_NETRAL
                )->count(),

            'negatif' =>
                $ulasan->where(
                    'sentimen',
                    M_UlasanWisata::SENTIMEN_NEGATIF
                )->count(),

            'belum_dianalisis' =>
                $ulasan->whereNull('sentimen')->count(),
        ];

        $statistik['sudah_ditanggapi'] =
            (clone $query)
                ->whereHas(
                    'percakapan',
                    function ($pesan) use ($pengelola) {

                        $pesan->where(
                            'id_pengelola',
                            $pengelola->id_pengelola
                        );
                    }
                )
                ->count();

        $statistik['belum_ditanggapi'] =
            $statistik['total_ulasan']
            - $statistik['sudah_ditanggapi'];

        return $statistik;
    }

    // =====================================================
    // PENCARIAN DAN FILTER ULASAN
    // =====================================================

    public function filterUlasan(Request $request)
    {
        return $this->aksesPengelolaan($request);
    }

    // =====================================================
    // AKSES PENGELOLAAN TANGGAPAN ULASAN
    // =====================================================

    public function aksesPengelolaan(Request $request)
    {
        $pengelola = $this->periksaSesiAkun(
            $request
        );

        $filter = $request->validate([
            'kata_kunci' => [
                'nullable',
                'string',
                'max:150',
            ],

            'id_tiket_destinasi' => [
                'nullable',
                'integer',
                'min:1',
            ],

            'rating' => [
                'nullable',
                'integer',
                'between:1,5',
            ],

            'sentimen' => [
                'nullable',
                'in:positif,netral,negatif,belum_dianalisis',
            ],

            'status_tanggapan' => [
                'nullable',
                'in:sudah_ditanggapi,belum_ditanggapi',
            ],
        ]);

        $daftarTiketDestinasi =
            DestinationTicket::query()
                ->withTrashed()
                ->where(
                    'owner_id',
                    $pengelola->user_id
                )
                ->orderBy('name')
                ->get();

        $query = $this->queryUlasanPengelola(
            $pengelola
        );

        $query->with([
            'pemesanan.user',
            'media',
        ]);

        $query->withCount([
            'percakapan as jumlah_tanggapan' =>
                function ($pesan) use ($pengelola) {

                    $pesan->where(
                        'id_pengelola',
                        $pengelola->id_pengelola
                    );
                },
        ]);

        // ---------------------------------------------
        // FILTER KATA KUNCI
        // ---------------------------------------------

        if (!empty($filter['kata_kunci'])) {

            $kataKunci = trim(
                $filter['kata_kunci']
            );

            $query->where(function ($pencarian) use (
                $kataKunci
            ) {

                $pencarian->where(
                    'teks_ulasan',
                    'like',
                    '%' . $kataKunci . '%'
                )

                    ->orWhereHas(
                        'pemesanan.user',
                        function ($pengguna) use (
                            $kataKunci
                        ) {

                            $pengguna->where(
                                'name',
                                'like',
                                '%' . $kataKunci . '%'
                            );
                        }
                    )

                    ->orWhereHas(
                        'pemesanan',
                        function ($pemesanan) use (
                            $kataKunci
                        ) {

                            $pemesanan->whereIn(
                                'bookable_id',

                                DestinationTicket::query()
                                    ->withTrashed()
                                    ->where(
                                        'name',
                                        'like',
                                        '%' . $kataKunci . '%'
                                    )
                                    ->select('id')
                            );
                        }
                    );
            });
        }

        // ---------------------------------------------
        // FILTER DESTINASI
        // ---------------------------------------------

        if (!empty($filter['id_tiket_destinasi'])) {

            $idTiketDestinasi =
                $filter['id_tiket_destinasi'];

            $query->whereHas(
                'pemesanan',
                function ($pemesanan) use (
                    $idTiketDestinasi
                ) {

                    $pemesanan->where(
                        'bookable_id',
                        $idTiketDestinasi
                    );
                }
            );
        }

        // ---------------------------------------------
        // FILTER RATING
        // ---------------------------------------------

        if (!empty($filter['rating'])) {

            $query->where(
                'rating',
                $filter['rating']
            );
        }

        // ---------------------------------------------
        // FILTER SENTIMEN
        // ---------------------------------------------

        if (!empty($filter['sentimen'])) {

            if (
                $filter['sentimen'] ===
                'belum_dianalisis'
            ) {

                $query->whereNull('sentimen');

            } else {

                $query->where(
                    'sentimen',
                    $filter['sentimen']
                );
            }
        }

        // ---------------------------------------------
        // FILTER STATUS TANGGAPAN
        // ---------------------------------------------

        if (!empty($filter['status_tanggapan'])) {

            $kondisiTanggapan =
                function ($pesan) use ($pengelola) {

                    $pesan->where(
                        'id_pengelola',
                        $pengelola->id_pengelola
                    );
                };

            if (
                $filter['status_tanggapan'] ===
                'sudah_ditanggapi'
            ) {

                $query->whereHas(
                    'percakapan',
                    $kondisiTanggapan
                );

            } else {

                $query->whereDoesntHave(
                    'percakapan',
                    $kondisiTanggapan
                );
            }
        }

        $daftarUlasan = $query
            ->latest('created_at')
            ->orderByDesc('id_ulasan')
            ->paginate(10)
            ->withQueryString();

        $statistikUlasan =
            $this->getStatistikUlasan(
                $pengelola
            );

        $jumlahHistori =
            $this->queryUlasanPengelola(
                $pengelola
            )
                ->onlyTrashed()
                ->count();

        return view(
            'pengelola::tanggapan-ulasan.index',
            compact(
                'pengelola',
                'daftarUlasan',
                'daftarTiketDestinasi',
                'statistikUlasan',
                'jumlahHistori',
                'filter'
            )
        );
    }
    // =====================================================
    // DETAIL ULASAN
    // =====================================================

    public function lihatUlasan(
        Request $request,
        int $idUlasan
    ) {

        $pengelola = $this->periksaSesiAkun($request);

        $detailUlasan = $this->validasiHakAkses(
            $pengelola,
            $idUlasan
        );

        $detailUlasan->load([
            'pemesanan.user',
            'media',
        ]);

        $tiketDestinasi = DestinationTicket::withTrashed()
            ->findOrFail(
                $detailUlasan->pemesanan->bookable_id
            );

        $mediaUlasan = M_MediaUlasan::getByUlasan(
            $idUlasan
        );

        $percakapan = M_PercakapanUlasan::getPercakapan(
            $idUlasan
        );

        $adaTanggapanPengelola =
            M_PercakapanUlasan::adaTanggapanPengelola(
                $idUlasan
            );

        $modeHistori = $detailUlasan->trashed();

        return view(
            'pengelola::tanggapan-ulasan.detail',
            compact(
                'pengelola',
                'detailUlasan',
                'tiketDestinasi',
                'mediaUlasan',
                'percakapan',
                'adaTanggapanPengelola',
                'modeHistori'
            )
        );
    }

    // =====================================================
    // MELIHAT TANGGAPAN DAN PERCAKAPAN
    // =====================================================

    public function lihatTanggapan(
        Request $request,
        int $idUlasan
    ) {

        return $this->lihatUlasan(
            $request,
            $idUlasan
        );
    }

    // =====================================================
    // DAFTAR HISTORI ULASAN
    // =====================================================

    public function daftarHistori(Request $request)
    {

        $pengelola = $this->periksaSesiAkun(
            $request
        );

        $daftarHistori = $this
            ->queryUlasanPengelola($pengelola)
            ->onlyTrashed()
            ->with([
                'pemesanan.user',
                'media',
            ])
            ->latest('deleted_at')
            ->paginate(10)
            ->withQueryString();

        $daftarTiketDestinasi =
            DestinationTicket::withTrashed()
                ->where(
                    'owner_id',
                    $pengelola->user_id
                )
                ->orderBy('name')
                ->get();

        return view(
            'pengelola::tanggapan-ulasan.histori',
            compact(
                'pengelola',
                'daftarHistori',
                'daftarTiketDestinasi'
            )
        );
    }

    // =====================================================
    // DETAIL HISTORI ULASAN
    // =====================================================

    public function lihatHistori(
        Request $request,
        int $idUlasan
    ) {

        $pengelola = $this->periksaSesiAkun(
            $request
        );

        $ulasan = $this->validasiHakAkses(
            $pengelola,
            $idUlasan
        );

        abort_unless(
            $ulasan->trashed(),
            404,
            'Histori ulasan tidak ditemukan.'
        );

        return $this->lihatUlasan(
            $request,
            $idUlasan
        );
    }

    // =====================================================
    // VALIDASI PERCAKAPAN
    // =====================================================

    private function validasiPercakapan(
        int $idUlasan,
        string $jenis
    ): void {

        $adaTanggapan =
            M_PercakapanUlasan::adaTanggapanPengelola(
                $idUlasan
            );

        if ($jenis === 'tanggapan' && $adaTanggapan) {

            throw ValidationException::withMessages([
                'teks_pesan' =>
                    'Tanggapan pertama sudah tersedia. '
                    . 'Silakan lanjutkan percakapan.',
            ]);
        }

        if ($jenis === 'balasan' && !$adaTanggapan) {

            throw ValidationException::withMessages([
                'teks_pesan' =>
                    'Berikan tanggapan pertama terlebih dahulu.',
            ]);
        }
    }

    // =====================================================
    // FORMULIR TAMBAH TANGGAPAN
    // =====================================================

    public function formulirTambahTanggapan(
        Request $request,
        int $idUlasan
    ) {

        $pengelola = $this->periksaSesiAkun(
            $request
        );

        $detailUlasan = $this->validasiHakAkses(
            $pengelola,
            $idUlasan
        );

        $this->validasiStatusUlasan(
            $detailUlasan
        );

        $this->validasiPercakapan(
            $idUlasan,
            'tanggapan'
        );

        $detailUlasan->load([
            'pemesanan.user',
            'media',
        ]);

        $tiketDestinasi = DestinationTicket::withTrashed()
            ->findOrFail(
                $detailUlasan->pemesanan->bookable_id
            );

        return view(
            'pengelola::tanggapan-ulasan.tambah',
            compact(
                'pengelola',
                'detailUlasan',
                'tiketDestinasi'
            )
        );
    }

    // =====================================================
    // CREATE — TAMBAH TANGGAPAN PERTAMA
    // =====================================================

    public function tambahTanggapan(
        Request $request,
        int $idUlasan
    ) {

        $pengelola = $this->periksaSesiAkun(
            $request
        );

        $this->validasiHakAkses(
            $pengelola,
            $idUlasan
        );

        $teks = $this->validasiTeks($request);

        DB::transaction(function () use (
            $pengelola,
            $idUlasan,
            $teks
        ) {

            $ulasan = M_UlasanWisata::withTrashed()
                ->where('id_ulasan', $idUlasan)
                ->lockForUpdate()
                ->firstOrFail();

            $this->validasiHakAkses(
                $pengelola,
                $idUlasan
            );

            $this->validasiStatusUlasan($ulasan);

            $this->validasiPercakapan(
                $idUlasan,
                'tanggapan'
            );

            M_PercakapanUlasan::create([

                'id_ulasan' => $idUlasan,

                'id_pesan_induk' => null,

                'id_wisatawan' => null,

                'id_pengelola' =>
                    $pengelola->id_pengelola,

                'teks_pesan' => $teks,
            ]);
        });

        if ($request->is('api/pengelola/tanggapan-ulasan/*')) {
            return response()->json([
                'message' => 'Tanggapan berhasil dikirim.',
                'id_ulasan' => $idUlasan,
            ]);
        }

        return redirect()
            ->route(
                'pengelola.tanggapan-ulasan.detail',
                $idUlasan
            )
            ->with(
                'success',
                'Tanggapan berhasil dikirim.'
            );
    }

    // =====================================================
    // FORMULIR UBAH TANGGAPAN ATAU BALASAN
    // =====================================================

    public function formulirUbahTanggapan(
        Request $request,
        int $idPesan
    ) {

        $pengelola = $this->periksaSesiAkun(
            $request
        );

        $detailTanggapan =
            M_PercakapanUlasan::getById(
                $idPesan
            );

        $this->validasiKepemilikanPesan(
            $pengelola,
            $detailTanggapan
        );

        $detailUlasan = $this->validasiHakAkses(
            $pengelola,
            $detailTanggapan->id_ulasan
        );

        $detailUlasan->load('pemesanan.user');

        $tiketDestinasi = DestinationTicket::withTrashed()
            ->findOrFail(
                $detailUlasan->pemesanan->bookable_id
            );

        return view(
            'pengelola::tanggapan-ulasan.ubah',
            compact(
                'pengelola',
                'detailTanggapan',
                'detailUlasan',
                'tiketDestinasi'
            )
        );
    }

    // =====================================================
    // UPDATE — UBAH TANGGAPAN ATAU BALASAN
    // =====================================================

    public function ubahTanggapan(
        Request $request,
        int $idPesan
    ) {

        $pengelola = $this->periksaSesiAkun(
            $request
        );

        $pesan = M_PercakapanUlasan::getById(
            $idPesan
        );

        $this->validasiKepemilikanPesan(
            $pengelola,
            $pesan
        );

        $teks = $this->validasiTeks($request);

        $idUlasan = $pesan->id_ulasan;

        DB::transaction(function () use (
            $pengelola,
            $idUlasan,
            $idPesan,
            $teks
        ) {

            $ulasan = M_UlasanWisata::withTrashed()
                ->where('id_ulasan', $idUlasan)
                ->lockForUpdate()
                ->firstOrFail();

            $this->validasiStatusUlasan($ulasan);

            $pesan = M_PercakapanUlasan::query()
                ->where('id_pesan', $idPesan)
                ->where('id_ulasan', $idUlasan)
                ->lockForUpdate()
                ->firstOrFail();

            $this->validasiKepemilikanPesan(
                $pengelola,
                $pesan
            );

            if ($pesan->teks_pesan !== $teks) {

                $pesan->update([
                    'teks_pesan' => $teks,
                ]);
            }
        });

        if ($request->is('api/pengelola/tanggapan-ulasan/*')) {
            return response()->json([
                'message' => 'Perubahan tanggapan berhasil disimpan.',
                'id_ulasan' => $idUlasan,
            ]);
        }

        return redirect()
            ->route(
                'pengelola.tanggapan-ulasan.detail',
                $idUlasan
            )
            ->with(
                'success',
                'Perubahan tanggapan berhasil disimpan.'
            );
    }

    // =====================================================
    // MENENTUKAN METODE PENGHAPUSAN
    // =====================================================

    private function tentukanMetodePenghapusan(
        M_PercakapanUlasan $pesan
    ): string {

        $keterkaitan = $pesan->getKeterkaitanData();

        if (
            $keterkaitan['memiliki_balasan']
            ?? false
        ) {

            return 'soft_delete';
        }

        return 'hard_delete';
    }

    // =====================================================
    // KONFIRMASI PENGHAPUSAN
    // =====================================================

    public function periksaPenghapusan(
        Request $request,
        int $idPesan
    ) {

        $pengelola = $this->periksaSesiAkun(
            $request
        );

        $detailTanggapan =
            M_PercakapanUlasan::getById(
                $idPesan
            );

        $this->validasiKepemilikanPesan(
            $pengelola,
            $detailTanggapan
        );

        $detailUlasan = $this->validasiHakAkses(
            $pengelola,
            $detailTanggapan->id_ulasan
        );

        $detailUlasan->load('pemesanan.user');

        $metodePenghapusan =
            $this->tentukanMetodePenghapusan(
                $detailTanggapan
            );

        $keterkaitan =
            $detailTanggapan->getKeterkaitanData();

        $tiketDestinasi = DestinationTicket::withTrashed()
            ->findOrFail(
                $detailUlasan->pemesanan->bookable_id
            );

        return view(
            'pengelola::tanggapan-ulasan.hapus',
            compact(
                'pengelola',
                'detailTanggapan',
                'detailUlasan',
                'tiketDestinasi',
                'metodePenghapusan',
                'keterkaitan'
            )
        );
    }

    // =====================================================
    // DELETE — HAPUS TANGGAPAN ATAU BALASAN
    // =====================================================

    public function hapusTanggapan(
        Request $request,
        int $idPesan
    ) {

        $pengelola = $this->periksaSesiAkun(
            $request
        );

        $pesan = M_PercakapanUlasan::getById(
            $idPesan
        );

        $this->validasiKepemilikanPesan(
            $pengelola,
            $pesan
        );

        $request->validate(
            [
                'konfirmasi' => [
                    'required',
                    'accepted',
                ],
            ],
            [
                'konfirmasi.required' =>
                    'Konfirmasi penghapusan diperlukan.',

                'konfirmasi.accepted' =>
                    'Anda harus menyetujui penghapusan.',
            ]
        );

        $idUlasan = $pesan->id_ulasan;

        DB::transaction(function () use (
            $pengelola,
            $idUlasan,
            $idPesan
        ) {

            $ulasan = M_UlasanWisata::withTrashed()
                ->where('id_ulasan', $idUlasan)
                ->lockForUpdate()
                ->firstOrFail();

            $this->validasiStatusUlasan($ulasan);

            $pesan = M_PercakapanUlasan::query()
                ->where('id_pesan', $idPesan)
                ->where('id_ulasan', $idUlasan)
                ->lockForUpdate()
                ->firstOrFail();

            $this->validasiKepemilikanPesan(
                $pengelola,
                $pesan
            );

            $metode = $this
                ->tentukanMetodePenghapusan(
                    $pesan
                );

            if ($metode === 'soft_delete') {

                $berhasil = $pesan->softDelete();

            } else {

                $berhasil = $pesan->hardDelete();
            }

            if (!$berhasil) {

                throw ValidationException::withMessages([
                    'tanggapan' =>
                        'Tanggapan gagal dihapus.',
                ]);
            }
        });

        if ($request->is('api/pengelola/tanggapan-ulasan/*')) {
            return response()->json([
                'message' => 'Tanggapan berhasil dihapus.',
                'id_ulasan' => $idUlasan,
            ]);
        }

        return redirect()
            ->route(
                'pengelola.tanggapan-ulasan.detail',
                $idUlasan
            )
            ->with(
                'success',
                'Tanggapan berhasil dihapus.'
            );
    }

    // =====================================================
    // TAMBAH BALASAN LANJUTAN
    // =====================================================

    public function tambahBalasan(
        Request $request,
        int $idUlasan
    ) {

        $pengelola = $this->periksaSesiAkun(
            $request
        );

        $this->validasiHakAkses(
            $pengelola,
            $idUlasan
        );

        $teks = $this->validasiTeks($request);

        $data = $request->validate([
            'id_pesan_induk' => [
                'required',
                'integer',
                'min:1',
            ],
        ]);

        DB::transaction(function () use (
            $pengelola,
            $idUlasan,
            $teks,
            $data
        ) {

            $ulasan = M_UlasanWisata::withTrashed()
                ->where('id_ulasan', $idUlasan)
                ->lockForUpdate()
                ->firstOrFail();

            $this->validasiHakAkses(
                $pengelola,
                $idUlasan
            );

            $this->validasiStatusUlasan($ulasan);

            $this->validasiPercakapan(
                $idUlasan,
                'balasan'
            );

            $pesanInduk =
                M_PercakapanUlasan::query()
                    ->where(
                        'id_pesan',
                        $data['id_pesan_induk']
                    )
                    ->where(
                        'id_ulasan',
                        $idUlasan
                    )
                    ->lockForUpdate()
                    ->first();

            if (!$pesanInduk) {

                throw ValidationException::withMessages([
                    'id_pesan_induk' =>
                        'Pesan yang akan dibalas '
                        . 'sudah tidak tersedia.',
                ]);
            }

            M_PercakapanUlasan::create([

                'id_ulasan' => $idUlasan,

                'id_pesan_induk' =>
                    $pesanInduk->id_pesan,

                'id_wisatawan' => null,

                'id_pengelola' =>
                    $pengelola->id_pengelola,

                'teks_pesan' => $teks,
            ]);
        });

        if ($request->is('api/pengelola/tanggapan-ulasan/*')) {
            return response()->json([
                'message' => 'Balasan berhasil dikirim.',
                'id_ulasan' => $idUlasan,
            ]);
        }

        return redirect()
            ->route(
                'pengelola.tanggapan-ulasan.detail',
                $idUlasan
            )
            ->with(
                'success',
                'Balasan berhasil dikirim.'
            );
    }
}
