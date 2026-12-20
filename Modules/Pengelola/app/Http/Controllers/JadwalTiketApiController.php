<?php

namespace Modules\Pengelola\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\DestinationTicket;
use App\Models\M_JadwalTiket;
use Illuminate\Http\Request;

class JadwalTiketApiController extends Controller
{
    private function webController(): JadwalTiketController
    {
        return app(JadwalTiketController::class);
    }

    // Mengambil daftar destinasi milik pengelola.
    public function index(Request $request)
    {
        $data = $this->webController()
            ->getDaftarTiketDestinasi($request)
            ->getData();

        $destinasi = $data['daftarTiketDestinasi'];

        return response()->json([
            'message' => 'Daftar destinasi berhasil diambil.',

            'data' => $destinasi->getCollection()
                ->map(fn ($item) => $this->formatDestinasi($item))
                ->values(),

            'pagination' => [
                'current_page' => $destinasi->currentPage(),
                'last_page' => $destinasi->lastPage(),
                'per_page' => $destinasi->perPage(),
                'total' => $destinasi->total(),
                'has_more_pages' => $destinasi->hasMorePages(),
            ],
        ]);
    }

    // Mengambil jadwal berdasarkan destinasi.
    public function daftar(
        Request $request,
        int $idTiketDestinasi
    ) {
        $data = $this->webController()
            ->getDaftarJadwal($request, $idTiketDestinasi)
            ->getData();

        $jadwal = $data['daftarJadwal'];

        $periode = $data['jadwalPerPeriode']->sortKeys();

        return response()->json([
            'message' => 'Daftar jadwal berhasil diambil.',

            'destinasi' => $this->formatDestinasi(
                $data['tiketDestinasi']
            ),

            'hari_ini' => now('Asia/Jakarta')->toDateString(),

            'waktu_sekarang' => now('Asia/Jakarta')
                ->toIso8601String(),

            'hari_operasional' => M_JadwalTiket::HARI_OPERASIONAL,

            'statistik' => [
                'total_periode' => $periode
                    ->reject(fn ($item, $key) =>
                        $key === 'Jadwal Lama'
                    )
                    ->count(),

                'total_jadwal' => $jadwal->count(),

                'total_kuota' => (int) $jadwal
                    ->sum('total_kuota'),
            ],

            'data' => $periode
                ->map(function ($item, $key) {

                    $pertama = $item->first();

                    return [
                        'periode' => $key,

                        'tanggal_mulai' => $pertama
                            ->tanggal_mulai?->format('Y-m-d'),

                        'tanggal_berakhir' => $pertama
                            ->tanggal_berakhir?->format('Y-m-d'),

                        'total_jadwal' => $item->count(),

                        'total_kuota' => (int) $item
                            ->sum('total_kuota'),

                        'jadwal' => $item
                            ->map(fn ($jadwal) =>
                                $this->formatJadwal($jadwal)
                            )
                            ->values(),
                    ];
                })
                ->values(),
        ]);
    }

    // Mengambil detail jadwal.
    public function detail(
        Request $request,
        int $idTiketDestinasi,
        int $idJadwal
    ) {
        $data = $this->webController()
            ->lihatDetailJadwal(
                $request,
                $idTiketDestinasi,
                $idJadwal
            )
            ->getData();

        return response()->json([
            'message' => 'Detail jadwal berhasil diambil.',

            'destinasi' => $this->formatDestinasi(
                $data['tiketDestinasi']
            ),

            'data' => $this->formatJadwal(
                $data['detailJadwal']
            ),
        ]);
    }

    // Memeriksa dampak penghapusan jadwal.
    public function konfirmasiHapus(
        Request $request,
        int $idTiketDestinasi,
        int $idJadwal
    ) {
        $data = $this->webController()
            ->periksaPenghapusan(
                $request,
                $idTiketDestinasi,
                $idJadwal
            )
            ->getData();

        return response()->json([
            'message' => 'Konfirmasi penghapusan berhasil diambil.',

            'data' => $this->formatJadwal(
                $data['detailJadwal']
            ),

            'informasi_dampak' => $data['informasiDampak'],
        ]);
    }

    // Format JSON destinasi.
    private function formatDestinasi(
        DestinationTicket $destinasi
    ): array {
        return [
            'id' => $destinasi->id,

            'name' => $destinasi->name,

            'kategori' => $destinasi->kategori,

            'location' => $destinasi->location,

            'status_publikasi' => $destinasi->status_publikasi,

            'has_foto' => filled($destinasi->image_path),

            'jumlah_jadwal' => (int) (
                $destinasi->jadwal_tiket_count
                ?? $destinasi->jadwalTiket()->count()
            ),
        ];
    }

    // Format JSON jadwal.
    private function formatJadwal(
        M_JadwalTiket $jadwal
    ): array {
        return [
            'id_jadwal' => $jadwal->id_jadwal,

            'id_tiket_destinasi' =>
                $jadwal->id_tiket_destinasi,

            'hari_operasional' =>
                $jadwal->hari_operasional,

            'tanggal_mulai' =>
                $jadwal->tanggal_mulai?->format('Y-m-d'),

            'tanggal_berakhir' =>
                $jadwal->tanggal_berakhir?->format('Y-m-d'),

            'jam_buka' => substr($jadwal->jam_buka, 0, 5),

            'jam_tutup' => substr($jadwal->jam_tutup, 0, 5),

            'kuota_tiket' => (int) $jadwal->total_kuota,

            'created_at' =>
                $jadwal->created_at?->toIso8601String(),

            'updated_at' =>
                $jadwal->updated_at?->toIso8601String(),
        ];
    }
}