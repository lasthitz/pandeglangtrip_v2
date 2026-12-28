<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Controllers\UlasanWisataController;
use App\Models\M_UlasanWisata;
use App\Models\M_MediaUlasan;
use App\Models\M_PercakapanUlasan;
use App\Models\Booking;

class UlasanWisataApiController extends Controller
{
    private function webController(): UlasanWisataController
    {
        return app(UlasanWisataController::class);
    }

    // Mengakses pengelolaan ulasan berdasarkan pemesanan.
    public function aksesPengelolaan(int $idPemesanan)
    {
        $data = $this->webController()
            ->aksesPengelolaan($idPemesanan)
            ->getData();

        return response()->json([
            'message' => 'Data pengelolaan ulasan berhasil diambil.',

            'pemesanan' => $this->formatPemesanan(
                $data['pemesanan']
            ),

            'kelayakan' => $data['kelayakan'],

            'ulasan_aktif' => $data['ulasanAktif']
                ? $this->formatUlasan($data['ulasanAktif'])
                : null,

            'histori_ulasan' => $data['historiUlasan']
                ->map(fn ($ulasan) =>
                    $this->formatUlasan($ulasan)
                )->values(),

            'media' => $data['mediaUlasan']
                ->map(fn ($media) =>
                    $this->formatMedia($media)
                )->values(),

            'percakapan' => $data['percakapan']
                ->map(fn ($pesan) =>
                    $this->formatPesan($pesan)
                )->values(),

            'ada_tanggapan_pengelola' =>
                $data['adaTanggapanPengelola'],
        ]);
    }

    // Menampilkan detail ulasan aktif.
    public function detail(int $idUlasan)
    {
        $data = $this->webController()
            ->lihatUlasan($idUlasan)
            ->getData();

        return $this->responsDetail($data);
    }

    // Menampilkan histori ulasan yang dihapus.
    public function histori(int $idUlasan)
    {
        $data = $this->webController()
            ->lihatHistori($idUlasan)
            ->getData();

        return $this->responsDetail($data);
    }

    private function responsDetail(array $data)
    {
        return response()->json([
            'message' => 'Detail ulasan berhasil diambil.',

            'pemesanan' => $this->formatPemesanan(
                $data['pemesanan']
            ),

            'data' => $this->formatUlasan(
                $data['ulasan']
            ),

            'media' => $data['mediaUlasan']
                ->map(fn ($media) =>
                    $this->formatMedia($media)
                )->values(),

            'percakapan' => $data['percakapan']
                ->map(fn ($pesan) =>
                    $this->formatPesan($pesan)
                )->values(),

            'hanya_baca' => $data['hanyaBaca'],

            'ada_tanggapan_pengelola' =>
                $data['adaTanggapanPengelola'],
        ]);
    }

    // Menampilkan seluruh ulasan publik destinasi.
    public function publik(int $idTiketDestinasi)
    {
        $data = $this->webController()
            ->lihatUlasanPublik($idTiketDestinasi)
            ->getData();

        $destinasi = $data['tiketDestinasi'];

        $daftarUlasan = $data['daftarUlasan'];

        return response()->json([
            'message' => 'Ulasan publik berhasil diambil.',

            'destinasi' => [
                'id' => $destinasi->id,
                'name' => $destinasi->name,
                'location' => $destinasi->location,
            ],

            'statistik_rating' => $data['statistikRating'],

            'data' => $daftarUlasan->getCollection()
                ->map(function ($ulasan) {

                    return [
                        'id_ulasan' => $ulasan->id_ulasan,

                        'nama_wisatawan' =>
                            $ulasan->pemesanan?->user?->name
                            ?? 'Wisatawan',

                        'rating' => (int) $ulasan->rating,

                        'teks_ulasan' => $ulasan->teks_ulasan,

                        'created_at' =>
                            $ulasan->created_at?->toIso8601String(),

                        'updated_at' =>
                            $ulasan->updated_at?->toIso8601String(),

                        'media' => $ulasan->media
                            ->map(fn ($media) =>
                                $this->formatMedia($media)
                            )->values(),

                        'percakapan' => $ulasan->percakapan
                            ->filter(fn ($pesan) =>
                                !$pesan->trashed()
                            )
                            ->map(fn ($pesan) =>
                                $this->formatPesan($pesan, false)
                            )->values(),
                    ];
                })->values(),

            'pagination' => [
                'current_page' => $daftarUlasan->currentPage(),
                'last_page' => $daftarUlasan->lastPage(),
                'per_page' => $daftarUlasan->perPage(),
                'total' => $daftarUlasan->total(),
                'has_more_pages' => $daftarUlasan->hasMorePages(),
            ],
        ]);
    }

    // Memeriksa metode penghapusan ulasan atau balasan.
    public function konfirmasiHapus(
        string $jenis,
        int $id
    ) {
        $data = $this->webController()
            ->periksaPenghapusan($jenis, $id)
            ->getData();

        return response()->json([
            'message' => 'Konfirmasi penghapusan berhasil diambil.',

            'jenis' => $data['jenis'],

            'ulasan' => $this->formatUlasan(
                $data['ulasan']
            ),

            'pesan' => $data['pesan']
                ? $this->formatPesan($data['pesan'])
                : null,

            'metode_penghapusan' =>
                $data['metodePenghapusan'],
        ]);
    }

    // Format pemesanan yang diperlukan untuk fitur ulasan.
    private function formatPemesanan(Booking $pemesanan): array
    {
        return [
            'id' => $pemesanan->id,

            'booking_code' => $pemesanan->booking_code,

            'status' => $pemesanan->status,

            'bookable_id' => $pemesanan->bookable_id,

            'nama_destinasi' =>
                $pemesanan->bookable?->name ?? 'Destinasi Wisata',

            'tanggal_kunjungan' =>
                $pemesanan->schedule?->visit_date?->format('Y-m-d'),
        ];
    }

    // Format ulasan milik wisatawan.
    private function formatUlasan(
        M_UlasanWisata $ulasan
    ): array {
        return [
            'id_ulasan' => $ulasan->id_ulasan,

            'id_pemesanan' => $ulasan->id_pemesanan,

            'rating' => (int) $ulasan->rating,

            'teks_ulasan' => $ulasan->teks_ulasan,

            'created_at' => $ulasan->created_at?->toIso8601String(),

            'updated_at' => $ulasan->updated_at?->toIso8601String(),

            'deleted_at' => $ulasan->deleted_at?->toIso8601String(),

            'is_deleted' => $ulasan->trashed(),
        ];
    }

    // Format media tanpa membuka lokasi penyimpanan internal.
    private function formatMedia(
        M_MediaUlasan $media
    ): array {
        return [
            'id_media' => $media->id_media,

            'id_ulasan' => $media->id_ulasan,

            'jenis_media' => $media->jenis_media,
        ];
    }

    // Format percakapan ulasan dan tanggapan.
    private function formatPesan(
        M_PercakapanUlasan $pesan,
        bool $pribadi = true
    ): array {

        $pengelola = $pesan->id_pengelola !== null;

        return [
            'id_pesan' => $pesan->id_pesan,

            'id_pesan_induk' => $pesan->id_pesan_induk,

            'peran' => $pengelola
                ? 'pengelola'
                : 'wisatawan',

            'nama_pengirim' => $pengelola
                ? ($pesan->pengelola?->nama_lengkap ?? 'Pengelola')
                : ($pesan->wisatawan?->name ?? 'Wisatawan'),

            'teks_pesan' => $pesan->trashed()
                ? null
                : $pesan->teks_pesan,

            'is_deleted' => $pesan->trashed(),

            'milik_saya' => $pribadi
                && !$pengelola
                && !$pesan->trashed()
                && (int) $pesan->id_wisatawan === (int) auth()->id(),

            'created_at' => $pesan->created_at?->toIso8601String(),

            'updated_at' => $pesan->updated_at?->toIso8601String(),
        ];
    }
}