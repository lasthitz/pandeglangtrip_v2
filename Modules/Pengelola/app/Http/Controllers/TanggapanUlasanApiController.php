<?php

namespace Modules\Pengelola\Http\Controllers;

use App\Models\DestinationTicket;
use App\Models\M_MediaUlasan;
use App\Models\M_UlasanWisata;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TanggapanUlasanApiController extends TanggapanUlasanController
{
    // =====================================================
    // DAFTAR ULASAN DAN FILTER
    // =====================================================

    public function indexApi(Request $request)
    {
        $data = parent::aksesPengelolaan($request)->getData();

        $daftar = $data['daftarUlasan'];

        $destinasi = $data['daftarTiketDestinasi']
            ->keyBy('id');

        return response()->json([
            'message' => 'Daftar ulasan berhasil diambil.',

            'statistik' => $data['statistikUlasan'],

            'jumlah_histori' => $data['jumlahHistori'],

            'filter' => $data['filter'],

            'daftar_destinasi' => $destinasi
                ->values()
                ->map(fn ($item) => $this->formatDestinasi($item)),

            'data' => $daftar->getCollection()
                ->map(fn ($ulasan) => $this->formatUlasan(
                    $ulasan,
                    $destinasi->get(
                        $ulasan->pemesanan?->bookable_id
                    )
                ))
                ->values(),

            'pagination' => $this->formatPagination($daftar),
        ]);
    }

    // =====================================================
    // DETAIL ULASAN
    // =====================================================

    public function detailApi(
        Request $request,
        int $idUlasan
    ) {
        $data = parent::lihatUlasan(
            $request,
            $idUlasan
        )->getData();

        return $this->responsDetail($data);
    }

    // =====================================================
    // DAFTAR HISTORI
    // =====================================================

    public function historiApi(Request $request)
    {
        $data = parent::daftarHistori($request)->getData();

        $daftar = $data['daftarHistori'];

        $destinasi = $data['daftarTiketDestinasi']
            ->keyBy('id');

        return response()->json([
            'message' => 'Daftar histori berhasil diambil.',

            'data' => $daftar->getCollection()
                ->map(fn ($ulasan) => $this->formatUlasan(
                    $ulasan,
                    $destinasi->get(
                        $ulasan->pemesanan?->bookable_id
                    )
                ))
                ->values(),

            'pagination' => $this->formatPagination($daftar),
        ]);
    }

    // =====================================================
    // DETAIL HISTORI
    // =====================================================

    public function detailHistoriApi(
        Request $request,
        int $idUlasan
    ) {
        $data = parent::lihatHistori(
            $request,
            $idUlasan
        )->getData();

        return $this->responsDetail($data);
    }

    // =====================================================
    // KONFIRMASI PENGHAPUSAN TANGGAPAN
    // =====================================================

    public function konfirmasiHapusApi(
        Request $request,
        int $idPesan
    ) {
        $data = parent::periksaPenghapusan(
            $request,
            $idPesan
        )->getData();

        return response()->json([
            'message' =>
                'Konfirmasi penghapusan berhasil diambil.',

            'ulasan' => $this->formatUlasan(
                $data['detailUlasan'],
                $data['tiketDestinasi']
            ),

            'pesan' => $this->formatPesan(
                $data['detailTanggapan'],
                (int) $data['pengelola']->id_pengelola
            ),

            'metode_penghapusan' =>
                $data['metodePenghapusan'],

            'keterkaitan' => $data['keterkaitan'],
        ]);
    }

    // =====================================================
    // MEDIA ULASAN
    // =====================================================

    public function mediaApi(
        Request $request,
        int $idMedia
    ) {
        $media = M_MediaUlasan::findOrFail($idMedia);

        // Menggunakan validasi hak akses pengelola
        // pada controller website.
        parent::lihatUlasan(
            $request,
            (int) $media->id_ulasan
        );

        $disk = Storage::disk('local');

        abort_unless(
            str_starts_with(
                $media->lokasi_berkas,
                'ulasan-wisata/' . $media->id_ulasan . '/'
            )
            && $disk->exists($media->lokasi_berkas),
            404,
            'Berkas media tidak ditemukan.'
        );

        return response()->file(
            $disk->path($media->lokasi_berkas),
            [
                'Content-Type' =>
                    $disk->mimeType($media->lokasi_berkas)
                        ?? 'application/octet-stream',

                'Cache-Control' => 'private, no-store',

                'X-Content-Type-Options' => 'nosniff',
            ]
        );
    }

    // =====================================================
    // FORMAT RESPONS DETAIL ULASAN
    // =====================================================

    private function responsDetail(array $data)
    {
        $ulasan = $data['detailUlasan'];

        $pengelolaId =
            (int) $data['pengelola']->id_pengelola;

        $jumlahTanggapan = $data['percakapan']
            ->filter(fn ($pesan) =>
                !$pesan->trashed()
                && (int) $pesan->id_pengelola === $pengelolaId
            )
            ->count();

        return response()->json([
            'message' => 'Detail ulasan berhasil diambil.',

            'data' => $this->formatUlasan(
                $ulasan,
                $data['tiketDestinasi'],
                $jumlahTanggapan
            ),

            'destinasi' => $this->formatDestinasi(
                $data['tiketDestinasi']
            ),

            'media' => $data['mediaUlasan']
                ->map(fn ($media) => $this->formatMedia($media))
                ->values(),

            'percakapan' => $data['percakapan']
                ->map(fn ($pesan) => $this->formatPesan(
                    $pesan,
                    $pengelolaId
                ))
                ->values(),

            'ada_tanggapan_pengelola' =>
                (bool) $data['adaTanggapanPengelola'],

            'hanya_baca' => (bool) $data['modeHistori'],
        ]);
    }

    // =====================================================
    // FORMAT DATA DESTINASI
    // =====================================================

    private function formatDestinasi(
        DestinationTicket $destinasi
    ): array {
        return [
            'id' => $destinasi->id,

            'name' => $destinasi->name,

            'kategori' => $destinasi->kategori,

            'location' => $destinasi->location,

            'status_publikasi' =>
                $destinasi->status_publikasi,

            'is_deleted' => $destinasi->trashed(),
        ];
    }

    // =====================================================
    // FORMAT DATA ULASAN
    // =====================================================

    private function formatUlasan(
        M_UlasanWisata $ulasan,
        ?DestinationTicket $destinasi = null,
        ?int $jumlahTanggapan = null
    ): array {

        $jumlahTanggapan ??= $ulasan->jumlah_tanggapan;

        return [
            'id_ulasan' => $ulasan->id_ulasan,

            'id_pemesanan' => $ulasan->id_pemesanan,

            'nama_wisatawan' =>
                $ulasan->pemesanan?->user?->name
                    ?? 'Wisatawan',

            'booking_code' =>
                $ulasan->pemesanan?->booking_code,

            'id_tiket_destinasi' =>
                $ulasan->pemesanan?->bookable_id,

            'nama_destinasi' =>
                $destinasi?->name ?? 'Destinasi wisata',

            'rating' => (int) $ulasan->rating,

            'teks_ulasan' => $ulasan->teks_ulasan,

            'sentimen' => $ulasan->sentimen,

            'jumlah_foto' => $ulasan->media
                ->where('jenis_media', 'foto')
                ->count(),

            'jumlah_video' => $ulasan->media
                ->where('jenis_media', 'video')
                ->count(),

            'jumlah_tanggapan' => $jumlahTanggapan,

            'status_tanggapan' =>
                $jumlahTanggapan === null
                    ? null
                    : (
                        $jumlahTanggapan > 0
                            ? 'sudah_ditanggapi'
                            : 'belum_ditanggapi'
                    ),

            'created_at' =>
                $ulasan->created_at?->toIso8601String(),

            'updated_at' =>
                $ulasan->updated_at?->toIso8601String(),

            'deleted_at' =>
                $ulasan->deleted_at?->toIso8601String(),

            'is_deleted' => $ulasan->trashed(),
        ];
    }

    // =====================================================
    // FORMAT MEDIA ULASAN
    // =====================================================

    private function formatMedia($media): array
    {
        return [
            'id_media' => $media->id_media,

            'id_ulasan' => $media->id_ulasan,

            'jenis_media' => $media->jenis_media,
        ];
    }

    // =====================================================
    // FORMAT PESAN PERCAKAPAN
    // =====================================================

    private function formatPesan(
        $pesan,
        int $idPengelola
    ): array {

        $isPengelola = $pesan->id_pengelola !== null;

        $milikSaya = $isPengelola
            && (int) $pesan->id_pengelola === $idPengelola;

        return [
            'id_pesan' => $pesan->id_pesan,

            'id_pesan_induk' => $pesan->id_pesan_induk,

            'peran' => $isPengelola
                ? 'pengelola'
                : 'wisatawan',

            'nama_pengirim' => $isPengelola
                ? ($pesan->pengelola?->nama_lengkap ?? 'Pengelola')
                : ($pesan->wisatawan?->name ?? 'Wisatawan'),

            'teks_pesan' => $pesan->trashed()
                ? null
                : $pesan->teks_pesan,

            'milik_saya' => $milikSaya,

            'is_deleted' => $pesan->trashed(),

            'created_at' =>
                $pesan->created_at?->toIso8601String(),

            'updated_at' =>
                $pesan->updated_at?->toIso8601String(),
        ];
    }

    // =====================================================
    // FORMAT PAGINATION
    // =====================================================

    private function formatPagination($pagination): array
    {
        return [
            'current_page' => $pagination->currentPage(),

            'last_page' => $pagination->lastPage(),

            'per_page' => $pagination->perPage(),

            'total' => $pagination->total(),

            'has_more_pages' => $pagination->hasMorePages(),
        ];
    }
}