<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\DestinationTicket;
use App\Models\DestinationTicketSchedule;
use App\Models\M_UlasanWisata;
use App\Models\M_MediaUlasan;
use App\Models\M_PercakapanUlasan;
use App\Models\M_Pengelola;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class UlasanWisataController extends Controller
{
    // =====================================================
    // VALIDASI HAK AKSES
    // =====================================================

    private function validasiHakAkses(
        $id,
        string $jenis
    ) {
        $user = auth()->user();

        abort_unless($user, 403);

        abort_unless(
            $user->role === 'wisatawan',
            403,
            'Akses hanya diberikan kepada wisatawan.'
        );

        switch ($jenis) {
            case 'pemesanan':

                $pemesanan = Booking::findOrFail($id);

                abort_unless(
                    (int) $pemesanan->user_id === (int) $user->id,
                    403,
                    'Pemesanan bukan milik Anda.'
                );

                abort_unless(
                    $pemesanan->bookable_type ===
                    (new DestinationTicket())->getMorphClass(),
                    403,
                    'Pemesanan bukan tiket destinasi.'
                );

                return $pemesanan;

            case 'ulasan':

                $ulasan = M_UlasanWisata::withTrashed()
                    ->findOrFail($id);

                $this->validasiHakAkses(
                    $ulasan->id_pemesanan,
                    'pemesanan'
                );

                return $ulasan;

            case 'pesan':

                $pesan = M_PercakapanUlasan::findOrFail($id);

                abort_unless(
                    $pesan->id_wisatawan !== null
                    && (int) $pesan->id_wisatawan === (int) $user->id
                    && $pesan->id_pengelola === null,
                    403,
                    'Pesan bukan milik Anda.'
                );

                $this->validasiHakAkses(
                    $pesan->id_ulasan,
                    'ulasan'
                );

                return $pesan;

            default:

                abort(400, 'Jenis akses tidak valid.');
        }
    }

    // =====================================================
    // VALIDASI KELAYAKAN PEMESANAN
    // =====================================================

    private function validasiKelayakan(
        $idPemesanan
    ): array {
        $pemesanan = $this->validasiHakAkses(
            $idPemesanan,
            'pemesanan'
        );

        if ($pemesanan->status === 'CANCELLED') {
            return [
                'layak' => false,
                'alasan' => 'Pemesanan telah dibatalkan.',
            ];
        }

        if ($pemesanan->status !== 'PAID') {
            return [
                'layak' => false,
                'alasan' => 'Pembayaran belum selesai.',
            ];
        }

        $jadwal = $pemesanan->schedule;

        if (
            !$jadwal instanceof DestinationTicketSchedule
            || !$jadwal->visit_date
            || !$jadwal->close_time
            || (int) $jadwal->destination_ticket_id
                !== (int) $pemesanan->bookable_id
        ) {
            return [
                'layak' => false,
                'alasan' => 'Jadwal kunjungan tidak tersedia atau tidak valid.',
            ];
        }

        // Wisatawan dapat memberikan ulasan setelah
        // pembayaran berhasil tanpa menunggu waktu
        // kunjungan atau jam operasional berakhir.

        $ulasanAktif = M_UlasanWisata::getAktifByPemesanan(
            $idPemesanan
        );

        if ($ulasanAktif) {
            return [
                'layak' => false,
                'alasan' => 'Pemesanan sudah memiliki ulasan aktif.',
            ];
        }

        return [
            'layak' => true,
            'alasan' => 'Pemesanan memenuhi syarat pemberian ulasan.',
        ];
    }

    // =====================================================
    // AKSES PENGELOLAAN ULASAN
    // =====================================================

    public function aksesPengelolaan($idPemesanan)
    {
        $pemesanan = $this->validasiHakAkses(
            $idPemesanan,
            'pemesanan'
        );

        $pemesanan->load([
            'bookable',
            'schedule',
            'payment',
        ]);

        $kelayakan = $this->validasiKelayakan(
            $idPemesanan
        );

        $ulasanAktif = M_UlasanWisata::getAktifByPemesanan(
            $idPemesanan
        );

        $historiUlasan = M_UlasanWisata::getHistoriByPemesanan(
            $idPemesanan
        );

        $mediaUlasan = collect();
        $percakapan = collect();
        $adaTanggapanPengelola = false;

        if ($ulasanAktif) {

            $mediaUlasan = M_MediaUlasan::getByUlasan(
                $ulasanAktif->id_ulasan
            );

            $percakapan = M_PercakapanUlasan::getPercakapan(
                $ulasanAktif->id_ulasan
            );

            $adaTanggapanPengelola =
                M_PercakapanUlasan::adaTanggapanPengelola(
                    $ulasanAktif->id_ulasan
                );
        }

        return view('ulasan-wisata.index', [
            'pemesanan' => $pemesanan,
            'kelayakan' => $kelayakan,
            'ulasanAktif' => $ulasanAktif,
            'historiUlasan' => $historiUlasan,
            'mediaUlasan' => $mediaUlasan,
            'percakapan' => $percakapan,
            'adaTanggapanPengelola' => $adaTanggapanPengelola,
        ]);
    }

    // =====================================================
    // VALIDASI DATA ULASAN
    // =====================================================

    private function validasiDataUlasan(
        Request $request
    ): array {

        if (is_string($request->input('teks_ulasan'))) {
            $request->merge([
                'teks_ulasan' => trim(
                    $request->input('teks_ulasan')
                ),
            ]);
        }

        $data = $request->validate([

            'rating' => [
                'required',
                'integer',
                'min:1',
                'max:5',
            ],

            'teks_ulasan' => [
                'required',
                'string',
                'min:10',
                'max:1000',
            ],

            'foto' => [
                'nullable',
                'array',
                'max:5',
            ],

            'foto.*' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png',
                'max:2048',
            ],

            'video' => [
                'nullable',
                'file',
                'mimes:mp4',
                'max:20480',
            ],

        ], [

            'rating.required' =>
                'Rating wajib diisi.',

            'rating.integer' =>
                'Rating harus berupa angka bulat.',

            'rating.min' =>
                'Rating minimal 1 bintang.',

            'rating.max' =>
                'Rating maksimal 5 bintang.',

            'teks_ulasan.required' =>
                'Teks ulasan wajib diisi.',

            'teks_ulasan.string' =>
                'Ulasan harus berupa teks.',

            'teks_ulasan.min' =>
                'Teks ulasan minimal 10 karakter.',

            'teks_ulasan.max' =>
                'Teks ulasan maksimal 1.000 karakter.',

            'foto.array' =>
                'Data foto tidak valid.',

            'foto.max' =>
                'Maksimal mengunggah 5 foto.',

            'foto.*.required' =>
                'Berkas foto tidak valid.',

            'foto.*.image' =>
                'Berkas yang diunggah harus berupa gambar.',

            'foto.*.mimes' =>
                'Format foto harus JPG, JPEG, atau PNG.',

            'foto.*.max' =>
                'Ukuran setiap foto maksimal 2 MB.',

            'video.file' =>
                'Berkas video tidak valid.',

            'video.mimes' =>
                'Format video harus MP4.',

            'video.max' =>
                'Ukuran video maksimal 20 MB.',

        ]);

        return $data;
    }

    // =====================================================
    // TAMBAH ULASAN WISATA (CREATE)
    // =====================================================

    public function tambahUlasan(
        Request $request,
        $idPemesanan
    ) {
        $this->validasiHakAkses(
            $idPemesanan,
            'pemesanan'
        );

        $kelayakan = $this->validasiKelayakan(
            $idPemesanan
        );

        if (!$kelayakan['layak']) {
            throw ValidationException::withMessages([
                'ulasan' => $kelayakan['alasan'],
            ]);
        }

        $data = $this->validasiDataUlasan($request);

        $berkasTersimpan = [];
        $idUlasanBaru = null;

        try {

            DB::transaction(function () use (
                $request,
                $idPemesanan,
                $data,
                &$berkasTersimpan,
                &$idUlasanBaru
            ) {

                $pemesanan = Booking::whereKey($idPemesanan)
                    ->lockForUpdate()
                    ->firstOrFail();

                $kelayakan = $this->validasiKelayakan(
                    $pemesanan->id
                );

                if (!$kelayakan['layak']) {
                    throw ValidationException::withMessages([
                        'ulasan' => $kelayakan['alasan'],
                    ]);
                }

                // Naive Bayes: KEEP semester depan.

                $ulasan = M_UlasanWisata::create([
                    'id_pemesanan' => $pemesanan->id,
                    'rating' => $data['rating'],
                    'teks_ulasan' => $data['teks_ulasan'],
                    'sentimen' => null,
                ]);

                $idUlasanBaru = $ulasan->id_ulasan;

                foreach ($request->file('foto', []) ?? [] as $foto) {

                    $this->simpanMedia(
                        $ulasan->id_ulasan,
                        $foto,
                        'foto',
                        $berkasTersimpan
                    );
                }

                if ($request->hasFile('video')) {

                    $this->simpanMedia(
                        $ulasan->id_ulasan,
                        $request->file('video'),
                        'video',
                        $berkasTersimpan
                    );
                }

            });

        } catch (\Throwable $e) {

            foreach ($berkasTersimpan as $lokasiBerkas) {

                try {

                    Storage::disk('local')->delete(
                        $lokasiBerkas
                    );

                } catch (\Throwable $errorBerkas) {

                    report($errorBerkas);
                }
            }

            if ($e instanceof ValidationException) {
                throw $e;
            }

            report($e);

            if (request()->is('api/ulasan-wisata/*')) {
                return response()->json(['message' => 'Ulasan gagal disimpan. Silakan coba kembali.'], 500);
            }

            return back()
                ->withInput()
                ->withErrors([
                    'ulasan' =>
                        'Ulasan gagal disimpan. Silakan coba kembali.',
                ]);
        }

        if (request()->is('api/ulasan-wisata/*')) {
            return response()->json(['message' => 'Ulasan wisata berhasil disimpan.', 'id_ulasan' => $idUlasanBaru], 201);
        }

        return back()->with(
            'success',
            'Ulasan wisata berhasil disimpan.'
        );
    }

    // =====================================================
    // PENYIMPANAN MEDIA ULASAN
    // =====================================================

    private function simpanMedia(
        $idUlasan,
        $berkas,
        string $jenisMedia,
        array &$berkasTersimpan
    ): void {

        $lokasiBerkas = $berkas->store(
            'ulasan-wisata/' . $idUlasan,
            'local'
        );

        if (!$lokasiBerkas) {
            throw new \RuntimeException(
                'Media ulasan gagal disimpan.'
            );
        }

        $berkasTersimpan[] = $lokasiBerkas;

        M_MediaUlasan::create([
            'id_ulasan' => $idUlasan,
            'jenis_media' => $jenisMedia,
            'lokasi_berkas' => $lokasiBerkas,
        ]);
    }

    // =====================================================
    // LIHAT DETAIL ULASAN (READ)
    // =====================================================

    public function lihatUlasan($idUlasan)
    {
        $ulasan = $this->validasiHakAkses(
            $idUlasan,
            'ulasan'
        );

        abort_if(
            $ulasan->trashed(),
            404,
            'Ulasan sudah tidak aktif.'
        );

        $pemesanan = $ulasan->pemesanan;

        $pemesanan->load([
            'bookable',
            'schedule',
            'payment',
        ]);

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

        return view('ulasan-wisata.detail', [
            'ulasan' => $ulasan,
            'pemesanan' => $pemesanan,
            'mediaUlasan' => $mediaUlasan,
            'percakapan' => $percakapan,
            'adaTanggapanPengelola' => $adaTanggapanPengelola,
            'hanyaBaca' => false,
        ]);
    }

    // =====================================================
    // LIHAT ULASAN PUBLIK
    // =====================================================

    public function lihatUlasanPublik($idTiketDestinasi)
    {
        $tiketDestinasi = DestinationTicket::findOrFail(
            $idTiketDestinasi
        );

        abort_unless(
            $tiketDestinasi->isAvailableToPublic(),
            404,
            'Destinasi tidak tersedia.'
        );

        $daftarUlasan = M_UlasanWisata::whereHas(
            'pemesanan',
            function ($query) use ($idTiketDestinasi) {

                $query->where(
                    'bookable_type',
                    (new DestinationTicket())->getMorphClass()
                )->where(
                    'bookable_id',
                    $idTiketDestinasi
                );
            }
        )
            ->with([
                'pemesanan.user',
                'media',
                'percakapan' => function ($query) {

                    $query->with([
                        'wisatawan',
                        'pengelola',
                    ])
                        ->orderBy('created_at')
                        ->orderBy('id_pesan');
                },
            ])
            ->latest('created_at')
            ->orderByDesc('id_ulasan')
            ->paginate(10);

        $statistik = M_UlasanWisata::getStatistikAktif(
            $idTiketDestinasi
        );

        $statistikRating = [
            'total_ulasan' => $statistik['total_ulasan'],
            'rata_rata_rating' => $statistik['rata_rata_rating'],
            'rating_1' => $statistik['rating_1'],
            'rating_2' => $statistik['rating_2'],
            'rating_3' => $statistik['rating_3'],
            'rating_4' => $statistik['rating_4'],
            'rating_5' => $statistik['rating_5'],
        ];

        return view('ulasan-wisata.publik', [
            'tiketDestinasi' => $tiketDestinasi,
            'daftarUlasan' => $daftarUlasan,
            'statistikRating' => $statistikRating,
            'hanyaBaca' => true,
        ]);
    }

    // =====================================================
    // LIHAT HISTORI ULASAN
    // =====================================================

    public function lihatHistori($idUlasan)
    {
        $ulasan = $this->validasiHakAkses(
            $idUlasan,
            'ulasan'
        );

        abort_unless(
            $ulasan->trashed(),
            404,
            'Histori ulasan tidak tersedia.'
        );

        $pemesanan = $ulasan->pemesanan;

        $pemesanan->load([
            'bookable',
            'schedule',
        ]);

        $mediaUlasan = M_MediaUlasan::getByUlasan(
            $idUlasan
        );

        $percakapan = M_PercakapanUlasan::getHistori(
            $idUlasan
        );

        return view('ulasan-wisata.histori', [
            'ulasan' => $ulasan,
            'pemesanan' => $pemesanan,
            'mediaUlasan' => $mediaUlasan,
            'percakapan' => $percakapan,
            'hanyaBaca' => true,
            'adaTanggapanPengelola' => false,
        ]);
    }

    // =====================================================
    // MENAMPILKAN MEDIA ULASAN
    // =====================================================

    public function tampilkanMedia($idMedia)
    {
        $media = M_MediaUlasan::findOrFail(
            $idMedia
        );

        $ulasan = M_UlasanWisata::withTrashed()
            ->findOrFail($media->id_ulasan);

        $pemesanan = $ulasan->pemesanan;

        abort_unless($pemesanan, 404);

        abort_unless(
            $pemesanan->bookable_type ===
            (new DestinationTicket())->getMorphClass(),
            404
        );

        $user = auth()->user();

        $pemilikUlasan = $user
            && $user->role === 'wisatawan'
            && (int) $user->id === (int) $pemesanan->user_id;

        $tiketDestinasi = DestinationTicket::find(
            $pemesanan->bookable_id
        );

        $aksesPublik = !$ulasan->trashed()
            && $tiketDestinasi
            && $tiketDestinasi->isAvailableToPublic();

        abort_unless(
            $pemilikUlasan || $aksesPublik,
            404,
            'Media tidak tersedia.'
        );

        $disk = Storage::disk('local');

        abort_unless(
            $disk->exists($media->lokasi_berkas),
            404,
            'Berkas media tidak ditemukan.'
        );

        return response()->file(
            $disk->path($media->lokasi_berkas),
            [
                'Cache-Control' => 'private, no-store',
                'X-Content-Type-Options' => 'nosniff',
            ]
        );
    }

    // =====================================================
    // FORM UBAH ULASAN
    // =====================================================

    public function formUbahUlasan($idUlasan)
    {
        $ulasan = $this->validasiHakAkses(
            $idUlasan,
            'ulasan'
        );

        abort_if(
            $ulasan->trashed(),
            404,
            'Ulasan sudah tidak aktif.'
        );

        $pemesanan = $ulasan->pemesanan;

        $pemesanan->load([
            'bookable',
            'schedule',
        ]);

        $mediaUlasan = M_MediaUlasan::getByUlasan(
            $idUlasan
        );

        return view('ulasan-wisata.ubah', [
            'ulasan' => $ulasan,
            'pemesanan' => $pemesanan,
            'mediaUlasan' => $mediaUlasan,
        ]);
    }

    // =====================================================
    // UBAH ULASAN WISATA (UPDATE)
    // =====================================================

    public function ubahUlasan(
        Request $request,
        $idUlasan
    ) {
        $ulasan = $this->validasiHakAkses(
            $idUlasan,
            'ulasan'
        );

        abort_if(
            $ulasan->trashed(),
            404,
            'Ulasan sudah tidak aktif.'
        );

        $data = $this->validasiDataUlasan($request);

        $dataMedia = $request->validate([

            'hapus_media' => [
                'nullable',
                'array',
                'max:6',
            ],

            'hapus_media.*' => [
                'required',
                'integer',
                'distinct',
            ],

        ], [

            'hapus_media.array' =>
                'Data penghapusan media tidak valid.',

            'hapus_media.*.integer' =>
                'Identitas media tidak valid.',

            'hapus_media.*.distinct' =>
                'Media tidak boleh dipilih lebih dari satu kali.',

        ]);

        $idMediaDihapus = collect(
            $dataMedia['hapus_media'] ?? []
        )->map(function ($id) {
            return (int) $id;
        })->values()->all();

        $berkasBaru = [];
        $berkasLama = [];
        $adaPerubahan = false;

        try {

            DB::transaction(function () use (
                $request,
                $idUlasan,
                $data,
                $idMediaDihapus,
                &$berkasBaru,
                &$berkasLama,
                &$adaPerubahan
            ) {

                // Mengunci ulasan selama proses perubahan.

                $ulasan = M_UlasanWisata::whereKey(
                    $idUlasan
                )->lockForUpdate()->firstOrFail();

                $this->validasiHakAkses(
                    $ulasan->id_pemesanan,
                    'pemesanan'
                );

                $mediaLama = $ulasan->media()
                    ->lockForUpdate()
                    ->get();

                // Memastikan seluruh media yang dipilih
                // benar-benar milik ulasan tersebut.

                $idMediaMilikUlasan = $mediaLama
                    ->pluck('id_media')
                    ->map(function ($id) {
                        return (int) $id;
                    })
                    ->all();

                if (array_diff(
                    $idMediaDihapus,
                    $idMediaMilikUlasan
                )) {
                    throw ValidationException::withMessages([
                        'hapus_media' =>
                            'Terdapat media yang bukan milik ulasan ini.',
                    ]);
                }

                // Menghitung media lama yang dipertahankan.

                $mediaDipertahankan = $mediaLama->filter(
                    function ($media) use ($idMediaDihapus) {

                        return !in_array(
                            (int) $media->id_media,
                            $idMediaDihapus,
                            true
                        );
                    }
                );

                $fotoBaru = $request->file('foto', []) ?? [];

                $videoBaru = $request->hasFile('video')
                    ? 1
                    : 0;

                $jumlahFoto =
                    $mediaDipertahankan
                        ->where('jenis_media', 'foto')
                        ->count()
                    + count($fotoBaru);

                $jumlahVideo =
                    $mediaDipertahankan
                        ->where('jenis_media', 'video')
                        ->count()
                    + $videoBaru;

                if ($jumlahFoto > 5) {

                    throw ValidationException::withMessages([
                        'foto' =>
                            'Jumlah keseluruhan foto maksimal 5.',
                    ]);
                }

                if ($jumlahVideo > 1) {

                    throw ValidationException::withMessages([
                        'video' =>
                            'Jumlah keseluruhan video maksimal 1.',
                    ]);
                }

                // Memeriksa perubahan rating dan teks.

                $ratingBerubah =
                    (int) $ulasan->rating
                    !== (int) $data['rating'];

                $teksBerubah =
                    $ulasan->teks_ulasan
                    !== $data['teks_ulasan'];

                $mediaBerubah =
                    !empty($idMediaDihapus)
                    || count($fotoBaru) > 0
                    || $videoBaru > 0;

                $adaPerubahan =
                    $ratingBerubah
                    || $teksBerubah
                    || $mediaBerubah;

                if (!$adaPerubahan) {
                    return;
                }

                // Menyimpan perubahan rating dan teks.

                $ulasan->rating = $data['rating'];

                $ulasan->teks_ulasan =
                    $data['teks_ulasan'];

                // Naive Bayes: KEEP semester depan.
                // Teks yang berubah perlu dianalisis ulang
                // setelah Naive Bayes diaktifkan.

                if ($teksBerubah) {
                    $ulasan->sentimen = null;
                }

                // Menghapus data media yang dipilih.
                // Berkas fisik baru dihapus setelah commit.

                foreach ($mediaLama as $media) {

                    if (in_array(
                        (int) $media->id_media,
                        $idMediaDihapus,
                        true
                    )) {

                        $berkasLama[] =
                            $media->lokasi_berkas;

                        $media->delete();
                    }
                }

                // Menambahkan foto baru.

                foreach ($fotoBaru as $foto) {

                    $this->simpanMedia(
                        $ulasan->id_ulasan,
                        $foto,
                        'foto',
                        $berkasBaru
                    );
                }

                // Menambahkan video baru.

                if ($request->hasFile('video')) {

                    $this->simpanMedia(
                        $ulasan->id_ulasan,
                        $request->file('video'),
                        'video',
                        $berkasBaru
                    );
                }

                // Memperbarui waktu perubahan ulasan,
                // termasuk jika hanya media yang berubah.

                $ulasan->updated_at = now();

                $ulasan->save();

            });

        } catch (\Throwable $e) {

            // Jika gagal, hapus hanya berkas baru.
            // Media lama tetap dipertahankan.

            foreach ($berkasBaru as $lokasiBerkas) {

                try {

                    Storage::disk('local')->delete(
                        $lokasiBerkas
                    );

                } catch (\Throwable $errorBerkas) {

                    report($errorBerkas);
                }
            }

            if (
                $e instanceof ValidationException
                || $e instanceof \Illuminate\Database\Eloquent\ModelNotFoundException
                || $e instanceof \Symfony\Component\HttpKernel\Exception\HttpExceptionInterface
            ) {
                throw $e;
            }

            report($e);

            if (request()->is('api/ulasan-wisata/*')) {
                return response()->json(['message' => 'Perubahan ulasan gagal disimpan.'], 500);
            }

            return back()
                ->withInput()
                ->withErrors([
                    'ulasan' =>
                        'Perubahan ulasan gagal disimpan.',
                ]);
        }

        // Menghapus berkas lama setelah transaksi berhasil.

        foreach ($berkasLama as $lokasiBerkas) {

            try {

                $berhasilDihapus = Storage::disk('local')
                    ->delete($lokasiBerkas);

                if (!$berhasilDihapus) {
                    throw new \RuntimeException(
                        'Berkas media lama gagal dihapus.'
                    );
                }

            } catch (\Throwable $e) {

                report($e);
            }
        }

        if (!$adaPerubahan) {

            if (request()->is('api/ulasan-wisata/*')) {
                return response()->json(['message' => 'Tidak terdapat perubahan pada ulasan.']);
            }

            return back()->with(
                'success',
                'Tidak terdapat perubahan pada ulasan.'
            );
        }

        if (request()->is('api/ulasan-wisata/*')) {
            return response()->json(['message' => 'Ulasan wisata berhasil diperbarui.']);
        }

        return back()->with(
            'success',
            'Ulasan wisata berhasil diperbarui.'
        );
    }

    // =====================================================
    // PEMERIKSAAN SEBELUM PENGHAPUSAN
    // =====================================================

    public function periksaPenghapusan(
        string $jenis,
        $id
    ) {
        abort_unless(
            in_array($jenis, ['ulasan', 'pesan'], true),
            404
        );

        if ($jenis === 'ulasan') {

            $ulasan = $this->validasiHakAkses(
                $id,
                'ulasan'
            );

            $pesan = null;

        } else {

            $pesan = $this->validasiHakAkses(
                $id,
                'pesan'
            );

            $ulasan = $pesan->ulasan;
        }

        abort_if(
            !$ulasan || $ulasan->trashed(),
            404,
            'Ulasan sudah tidak aktif.'
        );

        $metodePenghapusan =
            $this->tentukanMetodePenghapusan(
                $jenis,
                $id
            );

        return view('ulasan-wisata.hapus', [
            'jenis' => $jenis,
            'ulasan' => $ulasan,
            'pesan' => $pesan,
            'pemesanan' => $ulasan->pemesanan,
            'metodePenghapusan' => $metodePenghapusan,
        ]);
    }

    // =====================================================
    // PENENTUAN METODE PENGHAPUSAN
    // =====================================================

    private function tentukanMetodePenghapusan(
        string $jenis,
        $id
    ): string {

        if ($jenis === 'ulasan') {

            $ulasan = M_UlasanWisata::findOrFail($id);

            $keterkaitan = $ulasan->getKeterkaitanData();

            if ($keterkaitan['memiliki_percakapan']) {
                return 'soft_delete';
            }

            return 'hard_delete';
        }

        if ($jenis === 'pesan') {

            $pesan = M_PercakapanUlasan::findOrFail($id);

            $keterkaitan = $pesan->getKeterkaitanData();

            if ($keterkaitan['memiliki_balasan']) {
                return 'soft_delete';
            }

            return 'hard_delete';
        }

        abort(404, 'Jenis penghapusan tidak valid.');
    }

    // =====================================================
    // HAPUS ULASAN WISATA (DELETE)
    // =====================================================

    public function hapusUlasan($idUlasan)
    {
        $ulasan = $this->validasiHakAkses(
            $idUlasan,
            'ulasan'
        );

        abort_if(
            $ulasan->trashed(),
            404,
            'Ulasan sudah tidak aktif.'
        );

        $idPemesanan = $ulasan->id_pemesanan;

        $berkasDihapus = [];

        $metodePenghapusan = null;

        try {

            DB::transaction(function () use (
                $idUlasan,
                &$berkasDihapus,
                &$metodePenghapusan
            ) {

                // Mengunci ulasan selama penghapusan.

                $ulasan = M_UlasanWisata::whereKey(
                    $idUlasan
                )
                    ->lockForUpdate()
                    ->firstOrFail();

                // Memeriksa kembali hak akses.

                $this->validasiHakAkses(
                    $ulasan->id_pemesanan,
                    'pemesanan'
                );

                // Menentukan metode berdasarkan
                // kondisi data terbaru.

                $metodePenghapusan =
                    $this->tentukanMetodePenghapusan(
                        'ulasan',
                        $idUlasan
                    );

                if ($metodePenghapusan === 'soft_delete') {

                    // Histori ulasan, media, dan
                    // percakapan tetap dipertahankan.

                    if (!$ulasan->softDelete()) {
                        throw new \RuntimeException(
                            'Soft delete ulasan gagal.'
                        );
                    }

                } else {

                    // Mengambil lokasi media sebelum
                    // data dihapus permanen.

                    $berkasDihapus = $ulasan->media()
                        ->pluck('lokasi_berkas')
                        ->all();

                    // Data media ikut terhapus melalui
                    // foreign key cascadeOnDelete.

                    if (!$ulasan->hardDelete()) {
                        throw new \RuntimeException(
                            'Hard delete ulasan gagal.'
                        );
                    }
                }
            });

        } catch (\Throwable $e) {

            if (
                $e instanceof ValidationException
                || $e instanceof \Illuminate\Database\Eloquent\ModelNotFoundException
                || $e instanceof \Symfony\Component\HttpKernel\Exception\HttpExceptionInterface
            ) {
                throw $e;
            }

            report($e);

            if (request()->is('api/ulasan-wisata/*')) {
                return response()->json(['message' => 'Ulasan gagal dihapus. Silakan coba kembali.'], 500);
            }

            return back()->withErrors([
                'ulasan' =>
                    'Ulasan gagal dihapus. Silakan coba kembali.',
            ]);
        }

        // Menghapus berkas fisik setelah transaksi
        // hard delete berhasil.

        if ($metodePenghapusan === 'hard_delete') {

            foreach ($berkasDihapus as $lokasiBerkas) {

                try {

                    $berhasilDihapus = Storage::disk('local')
                        ->delete($lokasiBerkas);

                    if (!$berhasilDihapus) {
                        throw new \RuntimeException(
                            'Berkas media gagal dihapus.'
                        );
                    }

                } catch (\Throwable $e) {

                    report($e);
                }
            }
        }

        $pesan = $metodePenghapusan === 'soft_delete'
            ? 'Ulasan berhasil dihapus dan disimpan sebagai histori.'
            : 'Ulasan berhasil dihapus secara permanen.';

        if (request()->is('api/ulasan-wisata/*')) {
            return response()->json(['message' => $pesan, 'metode_penghapusan' => $metodePenghapusan]);
        }

        return redirect()
            ->route(
                'ulasan-wisata.index',
                ['idPemesanan' => $idPemesanan]
            )
            ->with('success', $pesan);
    }

    // =====================================================
    // VALIDASI BALASAN WISATAWAN
    // =====================================================

    private function validasiBalasan(
        Request $request,
        $idUlasan,
        bool $balasanBaru = true
    ): array {

        $ulasan = $this->validasiHakAkses(
            $idUlasan,
            'ulasan'
        );

        abort_if(
            $ulasan->trashed(),
            404,
            'Ulasan sudah tidak aktif.'
        );

        if (
            $balasanBaru
            && !M_PercakapanUlasan::adaTanggapanPengelola(
                $idUlasan
            )
        ) {

            throw ValidationException::withMessages([
                'teks_pesan' =>
                    'Ulasan belum mendapatkan tanggapan pengelola.',
            ]);
        }

        if (is_string($request->input('teks_pesan'))) {

            $request->merge([
                'teks_pesan' => trim(
                    $request->input('teks_pesan')
                ),
            ]);
        }

        return $request->validate([

            'teks_pesan' => [
                'required',
                'string',
                'min:1',
                'max:1000',
            ],

        ], [

            'teks_pesan.required' =>
                'Teks balasan wajib diisi.',

            'teks_pesan.string' =>
                'Balasan harus berupa teks.',

            'teks_pesan.min' =>
                'Balasan minimal 1 karakter.',

            'teks_pesan.max' =>
                'Balasan maksimal 1.000 karakter.',

        ]);
    }

    // =====================================================
    // TAMBAH BALASAN WISATAWAN (CREATE)
    // =====================================================

    public function tambahBalasan(
        Request $request,
        $idUlasan
    ) {
        $data = $this->validasiBalasan(
            $request,
            $idUlasan
        );

        DB::transaction(function () use (
            $data,
            $idUlasan
        ) {

            $ulasan = M_UlasanWisata::whereKey(
                $idUlasan
            )
                ->lockForUpdate()
                ->firstOrFail();

            $this->validasiHakAkses(
                $ulasan->id_pemesanan,
                'pemesanan'
            );

            // Mengambil tanggapan aktif terbaru pengelola.

            $pesanInduk = M_PercakapanUlasan::where(
                'id_ulasan',
                $idUlasan
            )
                ->whereNotNull('id_pengelola')
                ->whereNull('id_wisatawan')
                ->latest('created_at')
                ->orderByDesc('id_pesan')
                ->lockForUpdate()
                ->first();

            if (!$pesanInduk) {

                throw ValidationException::withMessages([
                    'teks_pesan' =>
                        'Tanggapan pengelola tidak tersedia.',
                ]);
            }

            // Menyimpan balasan tanpa analisis sentimen.

            M_PercakapanUlasan::create([
                'id_ulasan' => $idUlasan,
                'id_pesan_induk' => $pesanInduk->id_pesan,
                'id_wisatawan' => auth()->id(),
                'id_pengelola' => null,
                'teks_pesan' => $data['teks_pesan'],
            ]);
        });

        if (request()->is('api/ulasan-wisata/*')) {
            return response()->json(['message' => 'Balasan berhasil dikirim.'], 201);
        }

        return back()->with(
            'success',
            'Balasan berhasil dikirim.'
        );
    }

    // =====================================================
    // FORM UBAH BALASAN
    // =====================================================

    public function formUbahBalasan($idPesan)
    {
        $pesan = $this->validasiHakAkses(
            $idPesan,
            'pesan'
        );

        $ulasan = $pesan->ulasan;

        abort_if(
            !$ulasan || $ulasan->trashed(),
            404,
            'Ulasan sudah tidak aktif.'
        );

        return view('ulasan-wisata.ubah-balasan', [
            'pesan' => $pesan,
            'ulasan' => $ulasan,
            'pemesanan' => $ulasan->pemesanan,
        ]);
    }

    // =====================================================
    // UBAH BALASAN WISATAWAN (UPDATE)
    // =====================================================

    public function ubahBalasan(
        Request $request,
        $idPesan
    ) {
        $pesan = $this->validasiHakAkses(
            $idPesan,
            'pesan'
        );

        $idUlasan = $pesan->id_ulasan;

        $data = $this->validasiBalasan(
            $request,
            $idUlasan,
            false
        );

        $adaPerubahan = DB::transaction(
            function () use (
                $idPesan,
                $idUlasan,
                $data
            ) {

                $ulasan = M_UlasanWisata::whereKey(
                    $idUlasan
                )
                    ->lockForUpdate()
                    ->firstOrFail();

                $this->validasiHakAkses(
                    $ulasan->id_pemesanan,
                    'pemesanan'
                );

                $pesan = M_PercakapanUlasan::whereKey(
                    $idPesan
                )
                    ->where('id_ulasan', $idUlasan)
                    ->where('id_wisatawan', auth()->id())
                    ->whereNull('id_pengelola')
                    ->lockForUpdate()
                    ->firstOrFail();

                if (
                    $pesan->teks_pesan
                    === $data['teks_pesan']
                ) {
                    return false;
                }

                $pesan->teks_pesan =
                    $data['teks_pesan'];

                $pesan->save();

                return true;
            }
        );

        if (request()->is('api/ulasan-wisata/*')) {
            return response()->json(['message' => $adaPerubahan ? 'Balasan berhasil diperbarui.' : 'Tidak terdapat perubahan pada balasan.']);
        }

        return back()->with(
            'success',
            $adaPerubahan
                ? 'Balasan berhasil diperbarui.'
                : 'Tidak terdapat perubahan pada balasan.'
        );
    }

    // =====================================================
    // HAPUS BALASAN WISATAWAN (DELETE)
    // =====================================================

    public function hapusBalasan($idPesan)
    {
        $pesan = $this->validasiHakAkses(
            $idPesan,
            'pesan'
        );

        $idUlasan = $pesan->id_ulasan;

        $metodePenghapusan = DB::transaction(
            function () use (
                $idPesan,
                $idUlasan
            ) {

                $ulasan = M_UlasanWisata::whereKey(
                    $idUlasan
                )
                    ->lockForUpdate()
                    ->firstOrFail();

                $this->validasiHakAkses(
                    $ulasan->id_pemesanan,
                    'pemesanan'
                );

                $pesan = M_PercakapanUlasan::whereKey(
                    $idPesan
                )
                    ->where('id_ulasan', $idUlasan)
                    ->where('id_wisatawan', auth()->id())
                    ->whereNull('id_pengelola')
                    ->lockForUpdate()
                    ->firstOrFail();

                $metode =
                    $this->tentukanMetodePenghapusan(
                        'pesan',
                        $idPesan
                    );

                if ($metode === 'soft_delete') {

                    if (!$pesan->softDelete()) {

                        throw new \RuntimeException(
                            'Soft delete balasan gagal.'
                        );
                    }

                } else {

                    if (!$pesan->hardDelete()) {

                        throw new \RuntimeException(
                            'Hard delete balasan gagal.'
                        );
                    }
                }

                return $metode;
            }
        );

        $pesanBerhasil =
            $metodePenghapusan === 'soft_delete'
            ? 'Balasan berhasil dihapus dan disimpan sebagai histori.'
            : 'Balasan berhasil dihapus secara permanen.';

        if (request()->is('api/ulasan-wisata/*')) {
            return response()->json(['message' => $pesanBerhasil, 'metode_penghapusan' => $metodePenghapusan]);
        }

        return redirect()
            ->route(
                'ulasan-wisata.detail',
                ['idUlasan' => $idUlasan]
            )
            ->with('success', $pesanBerhasil);
    }
}