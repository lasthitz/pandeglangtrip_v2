<?php

namespace Modules\Pengelola\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\DestinationTicket;
use App\Models\M_Pengelola;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

use Illuminate\Validation\ValidationException;

class TiketDestinasiController extends Controller
{
    // Memeriksa sesi dan identitas pengelola
    private function periksaSesiAkun(Request $request): int
    {
        $user = $request->user();

        abort_if(!$user, 401, 'Silakan login terlebih dahulu.');

        abort_if(
            $user->role !== 'pengelola',
            403,
            'Anda tidak memiliki hak akses.'
        );

        $pengelola = M_Pengelola::where('user_id', $user->id)
            ->where('status_akun', 'approved')
            ->first();

        abort_if(
            !$pengelola,
            403,
            'Akun pengelola belum aktif.'
        );

        return $user->id;
    }

    // Memeriksa kepemilikan tiket destinasi
    private function periksaHakAkses(
        int $idTiket,
        int $ownerId
    ): DestinationTicket {
        return DestinationTicket::ownedBy($ownerId)
            ->findOrFail($idTiket);
    }

    // Mengambil daftar tiket destinasi milik pengelola
    public function ambilDaftarTiketDestinasi(Request $request)
    {
        $ownerId = $this->periksaSesiAkun($request);

        $filter = $request->validate([
            'q' => 'nullable|string|max:100',
            'status' => 'nullable|in:Draft,Dipublikasikan,Nonaktif',
        ]);

        $query = DestinationTicket::ownedBy($ownerId);

        // Ringkasan destinasi berdasarkan database
        $statistik = [
            'total' => (clone $query)->count(),

            'draft' => (clone $query)
                ->draft()
                ->count(),

            'dipublikasikan' => (clone $query)
                ->published()
                ->count(),

            'nonaktif' => (clone $query)
                ->inactive()
                ->count(),
        ];

        // Pencarian dan filter status
        $daftarTiketDestinasi = $query
            ->when(
                $filter['q'] ?? null,
                function ($query, $kataKunci) {
                    $query->where(
                        'name',
                        'like',
                        '%' . $kataKunci . '%'
                    );
                }
            )
            ->when(
                $filter['status'] ?? null,
                function ($query, $status) {
                    $query->where('status_publikasi', $status);
                }
            )
            ->withCount('schedules')
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view(
            'pengelola::tiket-destinasi.index',
            compact('daftarTiketDestinasi', 'statistik')
        );
    }

    // Mengambil detail tiket destinasi
    public function ambilDetailTiketDestinasi(
        Request $request,
        int $idTiket
    ) {
        $ownerId = $this->periksaSesiAkun($request);

        $detailTiketDestinasi = $this->periksaHakAkses(
            $idTiket,
            $ownerId
        );

        $detailTiketDestinasi->loadCount([
            'schedules',
            'bookings',
            'reviews',
        ]);

        return view(
            'pengelola::tiket-destinasi.detail',
            compact('detailTiketDestinasi')
        );
    }

        // Menampilkan formulir penambahan destinasi
    public function tambahTiketDestinasi(Request $request)
    {
        $this->periksaSesiAkun($request);

        return view('pengelola::tiket-destinasi.tambah');
    }

    // Ketentuan validasi media destinasi
    private function validasiMedia(): array
    {
        return [
            'foto' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],

            'video' => [
                'nullable',
                'file',
                'mimes:mp4,webm',
                'max:20480',
            ],
        ];
    }

    // Memvalidasi data yang akan disimpan sebagai Draft
    private function validasiDraft(Request $request): array
    {
        return $request->validate(
            array_merge([
                'name' => 'required|string|max:255',
                'kategori' => 'nullable|string|max:100',
                'description' => 'nullable|string',
                'location' => 'nullable|string|max:255',
                'fasilitas' => 'nullable|string',
                'ketentuan_umum' => 'nullable|string',
                'price' => 'nullable|numeric|min:0|max:9999999999.99|decimal:0,2',
                'ketentuan_tiket' => 'nullable|string',
                'is_active' => 'nullable|boolean',
            ], $this->validasiMedia()), [
                'name.required' => 'Nama destinasi wajib diisi.',
                'name.max' => 'Nama destinasi maksimal 255 karakter.',
                'kategori.max' => 'Kategori maksimal 100 karakter.',
                'location.max' => 'Alamat maksimal 255 karakter.',

                'price.numeric' => 'Harga tiket harus berupa angka.',
                'price.min' => 'Harga tiket tidak boleh negatif.',
                'price.max' => 'Harga tiket melebihi batas yang diizinkan.',
                'price.decimal' => 'Harga tiket maksimal dua angka desimal.',

                'foto.image' => 'Berkas harus berupa gambar.',
                'foto.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
                'foto.max' => 'Ukuran foto maksimal 5 MB.',

                'video.mimes' => 'Format video harus MP4 atau WEBM.',
                'video.max' => 'Ukuran video maksimal 20 MB.',

                'is_active.boolean' => 'Status tiket tidak valid.',
            ]
        );
    }

    // Menyimpan data destinasi beserta tiket sebagai Draft
    public function simpanDraft(Request $request)
    {
        $ownerId = $this->periksaSesiAkun($request);

        $data = $this->validasiDraft($request);

        $mediaTersimpan = [];

        try {
            // Menyimpan foto apabila diunggah
            if ($request->hasFile('foto')) {
                $pathFoto = $request->file('foto')
                    ->store('uc03-media/foto', 'local');

                if (!$pathFoto) {
                    throw new \RuntimeException(
                        'Gagal menyimpan foto destinasi.'
                    );
                }

                $mediaTersimpan[] = $pathFoto;
                $data['image_path'] = $pathFoto;
            }

            // Menyimpan video apabila diunggah
            if ($request->hasFile('video')) {
                $pathVideo = $request->file('video')
                    ->store('uc03-media/video', 'local');

                if (!$pathVideo) {
                    throw new \RuntimeException(
                        'Gagal menyimpan video destinasi.'
                    );
                }

                $mediaTersimpan[] = $pathVideo;
                $data['video_path'] = $pathVideo;
            }

            unset($data['foto'], $data['video']);

            // Menentukan pemilik berdasarkan sesi akun
            $data['owner_id'] = $ownerId;

            // Status publikasi awal selalu Draft
            $data['status_publikasi'] =
                DestinationTicket::STATUS_DRAFT;

            // Status tiket tidak aktif jika belum dipilih
            $data['is_active'] =
                (bool) ($data['is_active'] ?? false);

           // Menyimpan data menggunakan transaksi database
            $destinasi = DB::transaction(function () use ($data) {
                return DestinationTicket::create($data);
            });

        } catch (\Throwable $e) {

            // Membersihkan media jika penyimpanan gagal
            foreach ($mediaTersimpan as $path) {
                try {
                    Storage::disk('local')->delete($path);
                } catch (\Throwable $cleanupError) {
                    report($cleanupError);
                }
            }

            report($e);

            report($e);

// Respons khusus REST API mobile
if ($request->is('api/*')) {
    return response()->json([
        'message' =>
            'Penyimpanan Draft gagal. Silakan coba kembali.',
    ], 500);
}

// Respons website tetap dipertahankan
return back()
    ->withInput()
    ->with(
        'error',
        'Penyimpanan Draft gagal. Silakan coba kembali.'
    );
        }

       // Respons khusus REST API mobile
if ($request->is('api/*')) {
    return response()->json([
        'message' =>
            'Destinasi berhasil disimpan sebagai Draft.',

        'data' => $this->formatTiketApi($destinasi),
    ], 201);
}

// Respons website tetap dipertahankan
return redirect()
    ->route('pengelola.tiket-destinasi.index')
    ->with(
        'success',
        'Destinasi berhasil disimpan sebagai Draft.'
    );
    }

        // Menampilkan formulir perubahan destinasi atau tiket
    public function formulirPerubahan(
        Request $request,
        int $idTiket,
        string $bagian
    ) {
        $ownerId = $this->periksaSesiAkun($request);

        $detailTiketDestinasi = $this->periksaHakAkses(
            $idTiket,
            $ownerId
        );

        abort_unless(
            in_array($bagian, ['informasi', 'tiket'], true),
            404
        );

        return view(
            'pengelola::tiket-destinasi.ubah',
            compact('detailTiketDestinasi', 'bagian')
        );
    }

    // Memvalidasi data perubahan
    private function validasiPerubahan(
        Request $request,
        DestinationTicket $destinasi,
        string $bagian
    ): array {
        $wajib = $destinasi->isPublished()
            ? 'required'
            : 'nullable';

        if ($bagian === 'informasi') {

            return $request->validate(
                array_merge([
                    'name' => 'required|string|max:255',
                    'kategori' => "$wajib|string|max:100",
                    'description' => "$wajib|string",
                    'location' => "$wajib|string|max:255",
                    'fasilitas' => "$wajib|string",
                    'ketentuan_umum' => "$wajib|string",
                ], $this->validasiMedia())
            );
        }

        return $request->validate([
            'price' => "$wajib|numeric|min:0|max:9999999999.99|decimal:0,2",
            'ketentuan_tiket' => "$wajib|string",
            'is_active' => 'required|boolean',
        ], [
            'price.required' => 'Harga tiket wajib diisi.',
            'price.numeric' => 'Harga tiket harus berupa angka.',
            'price.min' => 'Harga tiket tidak boleh negatif.',
            'ketentuan_tiket.required' =>
                'Ketentuan tiket wajib diisi.',
            'is_active.required' => 'Status tiket wajib dipilih.',
            'is_active.boolean' => 'Status tiket tidak valid.',
        ]);
    }

    // Menyimpan perubahan informasi destinasi atau tiket
    public function ubahTiketDestinasi(
        Request $request,
        int $idTiket,
        string $bagian
    ) {
        $ownerId = $this->periksaSesiAkun($request);

        abort_unless(
            in_array($bagian, ['informasi', 'tiket'], true),
            404
        );

        $destinasi = $this->periksaHakAkses(
            $idTiket,
            $ownerId
        );

        $mediaBaru = [];
        $mediaLama = [];

        try {
            DB::transaction(function () use (
                $request,
                $idTiket,
                $ownerId,
                $bagian,
                &$mediaBaru,
                &$mediaLama
            ) {
                $destinasi = DestinationTicket::ownedBy($ownerId)
                    ->lockForUpdate()
                    ->findOrFail($idTiket);

                $data = $this->validasiPerubahan(
                    $request,
                    $destinasi,
                    $bagian
                );

                // Perubahan informasi dan media
                if ($bagian === 'informasi') {

                    $media = [
                        'foto' => [
                            'kolom' => 'image_path',
                            'folder' => 'uc03-media/foto',
                        ],
                        'video' => [
                            'kolom' => 'video_path',
                            'folder' => 'uc03-media/video',
                        ],
                    ];

                    foreach ($media as $input => $konfigurasi) {

                        if (!$request->hasFile($input)) {
                            continue;
                        }

                        $kolom = $konfigurasi['kolom'];

                        $path = $request->file($input)->store(
                            $konfigurasi['folder'],
                            'local'
                        );

                        if (!$path) {
                            throw new \RuntimeException(
                                'Gagal menyimpan media destinasi.'
                            );
                        }

                        $mediaBaru[] = $path;

                        if ($destinasi->{$kolom}) {
                            $mediaLama[] = $destinasi->{$kolom};
                        }

                        $data[$kolom] = $path;
                    }

                    unset($data['foto'], $data['video']);
                }

                // Destinasi yang dipublikasikan harus
                // tetap memiliki tiket aktif
                if (
                    $bagian === 'tiket'
                    && $destinasi->isPublished()
                    && !(bool) $data['is_active']
                ) {
                    throw ValidationException::withMessages([
                        'is_active' =>
                            'Nonaktifkan publikasi destinasi terlebih dahulu.',
                    ]);
                }

                // Memastikan media destinasi tetap tersedia
                if (
                    $bagian === 'informasi'
                    && $destinasi->isPublished()
                    && empty(
                        $data['image_path']
                        ?? $destinasi->image_path
                    )
                    && empty(
                        $data['video_path']
                        ?? $destinasi->video_path
                    )
                ) {
                    throw ValidationException::withMessages([
                        'foto' =>
                            'Destinasi wajib memiliki foto atau video.',
                    ]);
                }

                // Memperbarui destinasi tanpa mengubah
                // harga transaksi pemesanan sebelumnya
                $destinasi->update($data);
            });

        } catch (\Throwable $e) {

            // Membersihkan media baru jika perubahan gagal
            foreach ($mediaBaru as $path) {
                try {
                    Storage::disk('local')->delete($path);
                } catch (\Throwable $cleanupError) {
                    report($cleanupError);
                }
            }

            if (
                $e instanceof ValidationException
                || $e instanceof
                    \Illuminate\Database\Eloquent\ModelNotFoundException
            ) {
                throw $e;
            }

           report($e);

        // Respons khusus REST API mobile
        if ($request->is('api/*')) {
            return response()->json([
                'message' =>
                    'Perubahan destinasi gagal disimpan.',
            ], 500);
        }

        // Respons website tetap dipertahankan
        return back()
            ->withInput()
            ->with(
                'error',
                'Perubahan destinasi gagal disimpan.'
    );
        }

        // Menghapus media lama milik UC-03 setelah
        // perubahan database berhasil
        foreach ($mediaLama as $path) {

            if (
                !str_starts_with($path, 'uc03-media/foto/')
                && !str_starts_with($path, 'uc03-media/video/')
            ) {
                continue;
            }

            try {
                Storage::disk('local')->delete($path);
            } catch (\Throwable $cleanupError) {
                report($cleanupError);
            }
        }

                // Respons khusus REST API mobile
        if ($request->is('api/*')) {
            return response()->json([
                'message' =>
                    'Perubahan berhasil disimpan.',
            ], 200);
        }

        // Respons website tetap dipertahankan
        return redirect()
            ->route(
                'pengelola.tiket-destinasi.index'
            )
            ->with(
                'success',
                'Perubahan berhasil disimpan.'
            );
            }
        // Memvalidasi jadwal operasional dan kuota harian
private function validasiJadwalDanKuota(
    DestinationTicket $destinasi
): void {

    // Sinkronisasi otomatis jadwal UC-04
    app(\Modules\Pengelola\Services\JadwalTiketService::class)
        ->sinkronisasiJadwal($destinasi);

    $jadwalTersedia = $destinasi->schedules()
        ->where('is_active', true)
        ->whereDate('visit_date', '>=', now()->toDateString())
        ->whereColumn('open_time', '<', 'close_time')
        ->where('quota', '>', 0)
        ->where('remaining_quota', '>', 0)
        ->whereColumn('remaining_quota', '<=', 'quota')
        ->exists();

    if (!$jadwalTersedia) {
        throw ValidationException::withMessages([
            'jadwal' =>
                'Lengkapi jadwal operasional dan kuota harian '
                . 'melalui menu Kelola Jadwal Tiket.',
        ]);
    }
}

    // Memvalidasi persyaratan publikasi destinasi
    private function validasiPublikasi(
        DestinationTicket $destinasi
    ): void {
        $kesalahan = [];

        $informasiWajib = [
            'name' => 'Nama destinasi',
            'kategori' => 'Kategori destinasi',
            'description' => 'Deskripsi destinasi',
            'location' => 'Alamat destinasi',
            'fasilitas' => 'Fasilitas destinasi',
            'ketentuan_umum' => 'Ketentuan umum',
            'ketentuan_tiket' => 'Ketentuan tiket',
        ];

        // Memeriksa kelengkapan informasi wajib
        foreach ($informasiWajib as $kolom => $label) {

            if (blank($destinasi->{$kolom})) {
                $kesalahan[$kolom] =
                    $label . ' wajib dilengkapi.';
            }
        }

        // Memeriksa ketersediaan media
        if (
            blank($destinasi->image_path)
            && blank($destinasi->video_path)
        ) {
            $kesalahan['media'] =
                'Unggah minimal satu foto atau video destinasi.';
        }

        // Memeriksa harga tiket
        if (
            $destinasi->price === null
            || !is_numeric($destinasi->price)
            || $destinasi->price < 0
        ) {
            $kesalahan['price'] =
                'Harga tiket belum lengkap atau tidak valid.';
        }

        // Memeriksa status tiket
        if (!$destinasi->is_active) {
            $kesalahan['is_active'] =
                'Tiket destinasi harus berstatus Aktif.';
        }

        // Menampilkan informasi yang belum lengkap
        if (!empty($kesalahan)) {
            throw ValidationException::withMessages(
                $kesalahan
            );
        }

        // Memeriksa persyaratan jadwal dari UC-04
        $this->validasiJadwalDanKuota($destinasi);
    }

    // Mempublikasikan destinasi berstatus Draft
    public function publikasikanTiketDestinasi(
        Request $request,
        int $idTiket
    ) {
        $ownerId = $this->periksaSesiAkun($request);

        $this->periksaHakAkses(
            $idTiket,
            $ownerId
        );

        try {
            DB::transaction(function () use (
                $idTiket,
                $ownerId
            ) {
                $destinasi = DestinationTicket::ownedBy($ownerId)
                    ->lockForUpdate()
                    ->findOrFail($idTiket);

                // Memastikan destinasi berstatus Draft
                if (!$destinasi->isDraft()) {
                    throw ValidationException::withMessages([
                        'status_publikasi' =>
                            'Hanya destinasi berstatus Draft '
                            . 'yang dapat dipublikasikan melalui tindakan ini.',
                    ]);
                }

                // Memvalidasi seluruh persyaratan publikasi
                $this->validasiPublikasi($destinasi);

                // Menyimpan perubahan status publikasi
                $destinasi->update([
                    'status_publikasi' =>
                        DestinationTicket::STATUS_DIPUBLIKASIKAN,
                ]);
            });

        } catch (ValidationException $e) {

    // Respons validasi untuk REST API mobile
    if ($request->is('api/*')) {
        throw $e;
    }

    // Respons validasi website tetap dipertahankan
    if ($request->is('api/*')) {
    throw $e;
    }

    return back()->withErrors($e->errors());

        } catch (
            \Illuminate\Database\Eloquent\ModelNotFoundException $e
        ) {
            throw $e;

        } catch (\Throwable $e) {

            report($e);

// Respons kegagalan khusus API mobile
if ($request->is('api/*')) {
    return response()->json([
        'message' =>
            'Destinasi gagal dinonaktifkan. Silakan coba kembali.',
    ], 500);
}

// Respons khusus REST API mobile
if ($request->is('api/*')) {
    return response()->json([
        'message' =>
            'Publikasi destinasi gagal. Silakan coba kembali.',
    ], 500);
}

// Respons website tetap dipertahankan
return back()->with(
    'error',
    'Publikasi destinasi gagal. Silakan coba kembali.'
);
        }

        // Respons khusus REST API mobile
if ($request->is('api/*')) {
    return response()->json([
        'message' =>
            'Destinasi berhasil dipublikasikan.',
    ], 200);
}

// Respons website tetap dipertahankan
return redirect()
    ->route('pengelola.tiket-destinasi.index')
    ->with(
        'success',
        'Destinasi berhasil dipublikasikan.'
    );
    }
        // Menonaktifkan destinasi yang dipublikasikan
    public function nonaktifkanTiketDestinasi(
        Request $request,
        int $idTiket
    ) {
        $ownerId = $this->periksaSesiAkun($request);

        $this->periksaHakAkses(
            $idTiket,
            $ownerId
        );

        try {
            DB::transaction(function () use (
                $idTiket,
                $ownerId
            ) {
                $destinasi = DestinationTicket::ownedBy($ownerId)
                    ->lockForUpdate()
                    ->findOrFail($idTiket);

                // Memeriksa status destinasi
                if (!$destinasi->isPublished()) {
                    throw ValidationException::withMessages([
                        'status_publikasi' =>
                            'Hanya destinasi yang dipublikasikan '
                            . 'yang dapat dinonaktifkan.',
                    ]);
                }

                // Menghentikan publikasi tanpa menghapus data
                $destinasi->update([
                    'status_publikasi' =>
                        DestinationTicket::STATUS_NONAKTIF,
                ]);
            });

        } catch (ValidationException $e) {

            return back()->withErrors($e->errors());

        } catch (
            \Illuminate\Database\Eloquent\ModelNotFoundException $e
        ) {
            throw $e;

        } catch (\Throwable $e) {

            report($e);

            return back()->with(
                'error',
                'Destinasi gagal dinonaktifkan. '
                . 'Silakan coba kembali.'
            );
        }

        // Respons khusus API mobile
if ($request->is('api/*')) {
    return response()->json([
        'message' =>
            'Destinasi berhasil dinonaktifkan.',
    ], 200);
}

// Respons website tetap dipertahankan
return redirect()
    ->route('pengelola.tiket-destinasi.index')
    ->with(
        'success',
        'Destinasi berhasil dinonaktifkan.'
    );
    }

    // Mengaktifkan kembali destinasi berstatus Nonaktif
    public function aktifkanKembaliTiketDestinasi(
        Request $request,
        int $idTiket
    ) {
        $ownerId = $this->periksaSesiAkun($request);

        $this->periksaHakAkses(
            $idTiket,
            $ownerId
        );

        try {
            DB::transaction(function () use (
                $idTiket,
                $ownerId
            ) {
                $destinasi = DestinationTicket::ownedBy($ownerId)
                    ->lockForUpdate()
                    ->findOrFail($idTiket);

                // Memeriksa status awal destinasi
                if (!$destinasi->isInactive()) {
                    throw ValidationException::withMessages([
                        'status_publikasi' =>
                            'Hanya destinasi berstatus Nonaktif '
                            . 'yang dapat diaktifkan kembali.',
                    ]);
                }

                // Memeriksa kembali persyaratan publikasi
                $this->validasiPublikasi($destinasi);

                // Mengaktifkan kembali publikasi
                $destinasi->update([
                    'status_publikasi' =>
                        DestinationTicket::STATUS_DIPUBLIKASIKAN,
                ]);
            });

        } catch (ValidationException $e) {

            if ($request->is('api/*')) {
    throw $e;
}

return back()->withErrors($e->errors());

        } catch (
            \Illuminate\Database\Eloquent\ModelNotFoundException $e
        ) {
            throw $e;

        } catch (\Throwable $e) {

            report($e);

            // Respons kegagalan khusus API mobile
if ($request->is('api/*')) {
    return response()->json([
        'message' =>
            'Destinasi gagal diaktifkan kembali. Silakan coba kembali.',
    ], 500);
}

            return back()->with(
                'error',
                'Destinasi gagal diaktifkan kembali. '
                . 'Silakan coba kembali.'
            );
        }

        // Respons khusus API mobile
if ($request->is('api/*')) {
    return response()->json([
        'message' =>
            'Destinasi berhasil diaktifkan kembali.',
    ], 200);
}

// Respons website tetap dipertahankan
return redirect()
    ->route('pengelola.tiket-destinasi.index')
    ->with(
        'success',
        'Destinasi berhasil diaktifkan kembali.'
    );
    }
        // Memeriksa riwayat dan pemesanan aktif
    private function periksaRiwayatPemesanan(
        DestinationTicket $destinasi
    ): array {
        $pemesanan = $destinasi->bookings();

        $memilikiRiwayat = (clone $pemesanan)->exists();

        // Memeriksa pemesanan yang belum diselesaikan
        $pemesananPending = (clone $pemesanan)
            ->where('status', 'PENDING')
            ->exists();

        // Memeriksa pemesanan yang sudah dibayar
        $jadwalAktif = $destinasi->schedules()
            ->whereDate(
                'visit_date',
                '>=',
                now()->toDateString()
            )
            ->pluck('id');

        $pemesananPaid = (clone $pemesanan)
            ->where('status', 'PAID')
            ->where(function ($query) use ($jadwalAktif) {
                $query->whereIn('schedule_id', $jadwalAktif)
                    ->orWhereNotIn(
                        'schedule_id',
                        function ($subquery) {
                            $subquery->select('id')
                                ->from('destination_ticket_schedules');
                        }
                    );
            })
            ->exists();

        return [
            'memiliki_riwayat' => $memilikiRiwayat,
            'pemesanan_aktif' =>
                $pemesananPending || $pemesananPaid,
            'memiliki_ulasan' =>
                $destinasi->reviews()->exists(),
        ];
    }

    // Menentukan jenis penghapusan
    private function validasiPenghapusan(
        DestinationTicket $destinasi
    ): string {
        $riwayat = $this->periksaRiwayatPemesanan(
            $destinasi
        );

        // Menolak penghapusan jika ada pemesanan aktif
        if ($riwayat['pemesanan_aktif']) {
            throw ValidationException::withMessages([
                'hapus' =>
                    'Destinasi tidak dapat dihapus karena '
                    . 'masih memiliki pemesanan aktif.',
            ]);
        }

        // Mempertahankan riwayat pemesanan dan ulasan
        if (
            $riwayat['memiliki_riwayat']
            || $riwayat['memiliki_ulasan']
        ) {
            return 'soft';
        }

        return 'hard';
    }

    // Menampilkan konfirmasi dan dampak penghapusan
    public function konfirmasiPenghapusan(
    Request $request,
    int $idTiket
) {
    $ownerId = $this->periksaSesiAkun($request);

    $detailTiketDestinasi = $this->periksaHakAkses(
        $idTiket,
        $ownerId
    );

    try {
        $jenisPenghapusan = $this->validasiPenghapusan(
            $detailTiketDestinasi
        );
    } catch (ValidationException $e) {

        if ($request->is('api/*')) {
            throw $e;
        }

        return back()->withErrors($e->errors());
    }

    if ($request->is('api/*')) {
        return response()->json([
            'message' => 'Konfirmasi penghapusan destinasi berhasil diambil.',
            'data' => [
                'id' => $detailTiketDestinasi->id,
                'name' => $detailTiketDestinasi->name,
                'jenis_penghapusan' => $jenisPenghapusan,
            ],
        ]);
    }

    return view(
        'pengelola::tiket-destinasi.hapus',
        compact(
            'detailTiketDestinasi',
            'jenisPenghapusan'
        )
    );
}    // Menghapus destinasi sesuai kondisi riwayat
    public function hapusTiketDestinasi(
        Request $request,
        int $idTiket
    ) {
        $ownerId = $this->periksaSesiAkun($request);

        $this->periksaHakAkses(
            $idTiket,
            $ownerId
        );

        // Memastikan pengelola menyetujui penghapusan
        $request->validate([
            'konfirmasi' => 'accepted',
        ], [
            'konfirmasi.accepted' =>
                'Konfirmasi penghapusan wajib disetujui.',
        ]);

        $mediaDihapus = [];

        try {
            $jenisPenghapusan = DB::transaction(
                function () use (
                    $ownerId,
                    $idTiket,
                    &$mediaDihapus
                ) {
                    $destinasi =
                        DestinationTicket::ownedBy($ownerId)
                            ->lockForUpdate()
                            ->findOrFail($idTiket);

                    // Memeriksa kembali persyaratan penghapusan
                    $jenis = $this->validasiPenghapusan(
                        $destinasi
                    );

                    if ($jenis === 'soft') {

                        // Menyembunyikan destinasi
                        // tanpa menghapus riwayat
                        $destinasi->update([
                            'status_publikasi' =>
                                DestinationTicket::STATUS_NONAKTIF,

                            'is_active' => false,
                        ]);

                        $destinasi->delete();

                    } else {

                        // Mencatat media yang akan dibersihkan
                        $mediaDihapus = array_filter([
                            $destinasi->image_path,
                            $destinasi->video_path,
                        ]);

                        // Menghapus data secara permanen
                        $destinasi->forceDelete();
                    }

                    return $jenis;
                }
            );

        } catch (ValidationException $e) {

            // Respons validasi mobile
            if ($request->is('api/*')) {
                throw $e;
            }

            // Respons validasi website
            return back()->withErrors($e->errors());

        } catch (
            \Illuminate\Database\Eloquent\ModelNotFoundException $e
        ) {
            throw $e;

        } catch (\Throwable $e) {

            report($e);

            // Respons kegagalan mobile
            if ($request->is('api/*')) {
                return response()->json([
                    'message' =>
                        'Penghapusan destinasi gagal. '
                        . 'Silakan coba kembali.',
                ], 500);
            }

            // Respons kegagalan website
            return back()->with(
                'error',
                'Penghapusan destinasi gagal. '
                    . 'Silakan coba kembali.'
            );
        }

        // Membersihkan media setelah Hard Delete berhasil
        if ($jenisPenghapusan === 'hard') {

            foreach ($mediaDihapus as $path) {

                // Melindungi media bawaan kelompok
                if (
                    !str_starts_with($path, 'uc03-media/foto/')
                    && !str_starts_with($path, 'uc03-media/video/')
                ) {
                    continue;
                }

                try {
                    Storage::disk('local')->delete($path);

                } catch (\Throwable $cleanupError) {
                    report($cleanupError);
                }
            }
        }

        $pesan = $jenisPenghapusan === 'soft'
            ? 'Destinasi berhasil dihapus dari daftar. '
                . 'Riwayat tetap tersimpan.'
            : 'Destinasi berhasil dihapus secara permanen.';

        // Respons keberhasilan mobile
        if ($request->is('api/*')) {
            return response()->json([
                'message' => $pesan,
                'jenis_penghapusan' => $jenisPenghapusan,
            ], 200);
        }

        // Respons keberhasilan website
        return redirect()
            ->route('pengelola.tiket-destinasi.index')
            ->with('success', $pesan);
    }
        // REST API akses media destinasi untuk mobile
    public function apiMediaTiketDestinasi(
        Request $request,
        int $idTiket,
        string $jenis
    ) {
        // Memeriksa autentikasi pengelola
        $ownerId = $this->periksaSesiAkun($request);

        // Memastikan destinasi milik pengelola
        $this->periksaHakAkses(
            $idTiket,
            $ownerId
        );

        // Menggunakan mekanisme akses media website
        return $this->tampilkanMedia(
            $request,
            $idTiket,
            $jenis
        );
    }
        // Mengatur hak akses foto dan video destinasi
    public function tampilkanMedia(
        Request $request,
        int $idTiket,
        string $jenis
    ) {
        $destinasi = DestinationTicket::findOrFail($idTiket);

        $user = $request->user();

        $pemilik = $user
            && $user->role === 'pengelola'
            && (int) $destinasi->owner_id === (int) $user->id;

        if (!$destinasi->isAvailableToPublic()) {

            abort_unless($pemilik, 404);

            $this->periksaSesiAkun($request);
        }

        abort_unless(
            in_array($jenis, ['foto', 'video'], true),
            404
        );

        $path = $jenis === 'foto'
            ? $destinasi->image_path
            : $destinasi->video_path;

        abort_unless(
            filled($path)
            && str_starts_with(
                $path,
                'uc03-media/' . $jenis . '/'
            ),
            404
        );

        abort_unless(
            Storage::disk('local')->exists($path),
            404
        );

       
if ($jenis === 'foto') {

    return response(
        Storage::disk('local')->get($path),
        200,
        [
            'Content-Type' => Storage::disk('local')
                ->mimeType($path),

            'Cache-Control' => 'private, no-store',

            'X-Content-Type-Options' => 'nosniff',
        ]
    );
}

return response()->file(
    Storage::disk('local')->path($path),
    [
        'Cache-Control' => 'private, no-store',
        'X-Content-Type-Options' => 'nosniff',
    ]
);

    }
        // ==================================================
    // REST API KELOLA TIKET DESTINASI MOBILE
    // ==================================================

    // Mengambil daftar tiket destinasi untuk mobile
    public function apiDaftarTiketDestinasi(
        Request $request
    ) {
        $data = $this->ambilDaftarTiketDestinasi(
            $request
        )->getData();

        $daftar = $data['daftarTiketDestinasi'];

        return response()->json([
            'message' =>
                'Daftar tiket destinasi berhasil diambil.',

            'statistik' => $data['statistik'],

            'data' => $daftar->getCollection()
                ->map(function ($tiket) {
                    return $this->formatTiketApi($tiket);
                })
                ->values(),

            'pagination' => [
                'current_page' => $daftar->currentPage(),
                'last_page' => $daftar->lastPage(),
                'per_page' => $daftar->perPage(),
                'total' => $daftar->total(),
                'has_more_pages' => $daftar->hasMorePages(),
            ],
        ]);
    }

    // Mengambil detail tiket destinasi untuk mobile
    public function apiDetailTiketDestinasi(
        Request $request,
        int $idTiket
    ) {
        $data = $this->ambilDetailTiketDestinasi(
            $request,
            $idTiket
        )->getData();

        $tiket = $data['detailTiketDestinasi'];

        return response()->json([
            'message' =>
                'Detail tiket destinasi berhasil diambil.',

            'data' => $this->formatTiketApi($tiket),
        ]);
    }

    // Menyusun data yang diperlukan aplikasi mobile
    private function formatTiketApi(
        DestinationTicket $tiket
    ): array {
        return [
            'id' => $tiket->id,

            'name' => $tiket->name,

            'kategori' => $tiket->kategori,

            'description' => $tiket->description,

            'location' => $tiket->location,

            'fasilitas' => $tiket->fasilitas,

            'ketentuan_umum' => $tiket->ketentuan_umum,

            'price' => $tiket->price,

            'ketentuan_tiket' => $tiket->ketentuan_tiket,

            'is_active' => (bool) $tiket->is_active,

            'status_publikasi' =>
                $tiket->status_publikasi,

            'has_foto' => filled($tiket->image_path),

            'has_video' => filled($tiket->video_path),

            'schedules_count' =>
                $tiket->schedules_count,

            'bookings_count' =>
                $tiket->bookings_count,

            'reviews_count' =>
                $tiket->reviews_count,

            'created_at' =>
                $tiket->created_at?->toIso8601String(),

            'updated_at' =>
                $tiket->updated_at?->toIso8601String(),
        ];
    }
}