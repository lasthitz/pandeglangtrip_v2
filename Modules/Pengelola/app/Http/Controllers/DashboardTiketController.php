<?php

namespace Modules\Pengelola\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\DestinationTicket;
use App\Models\DestinationTicketSchedule;
use App\Models\M_Pengelola;
use App\Models\M_UlasanWisata;
use Illuminate\Http\Request;

class DashboardTiketController extends Controller
{
    public function __invoke(Request $request)
    {
        // Memeriksa sesi dan hak akses pengelola
        $user = $request->user();

        abort_unless(
            $user && $user->role === 'pengelola',
            403
        );

        $pengelola = M_Pengelola::where(
            'user_id',
            $user->id
        )
            ->where('status_akun', 'approved')
            ->firstOrFail();

        // Mengambil destinasi milik pengelola
        $destinasi = DestinationTicket::ownedBy(
            $user->id
        );

        // Menyertakan destinasi yang mengalami Soft Delete
        // untuk menjaga statistik riwayat penjualan
        $idDestinasi = DestinationTicket::withTrashed()
            ->ownedBy($user->id)
            ->select('id');

        // Mengambil pemesanan khusus tiket destinasi
        $pemesanan = Booking::query()
            ->where('bookable_type', 'destination')
            ->whereIn('bookable_id', $idDestinasi);

        // Pemesanan yang sudah dibayar
        $pemesananDibayar = (clone $pemesanan)
            ->where('status', 'PAID');

        // Statistik utama dashboard
        $statistik = [

            'pendapatan' => (clone $pemesananDibayar)
                ->sum('total_price'),

            'tiket_terjual' => (clone $pemesananDibayar)
                ->sum('quantity'),

            'destinasi_aktif' => (clone $destinasi)
                ->active()
                ->count(),

            'total_pemesanan' => (clone $pemesanan)
                ->count(),

            'total_destinasi' => (clone $destinasi)
                ->count(),

            'draft' => (clone $destinasi)
                ->draft()
                ->count(),

            'nonaktif' => (clone $destinasi)
                ->inactive()
                ->count(),
        ];

        // Grafik penjualan tujuh hari terakhir
        $grafikPenjualan = [];

        for ($i = 6; $i >= 0; $i--) {

            $tanggal = now()->subDays($i);

            $grafikPenjualan[] = [

                'label' => $tanggal->format('d/m'),

                'jumlah' => (int) (clone $pemesananDibayar)
                    ->whereDate(
                        'created_at',
                        $tanggal->toDateString()
                    )
                    ->sum('quantity'),
            ];
        }

        // Mengambil jadwal operasional
        $jadwal = DestinationTicketSchedule::query()
            ->whereIn(
                'destination_ticket_id',
                (clone $destinasi)->select('id')
            )
            ->where('is_active', true)
            ->whereDate(
                'visit_date',
                '>=',
                now()->toDateString()
            );

        // Ringkasan jadwal dan kuota
        $ringkasanJadwal = [

            'total_jadwal' => (clone $jadwal)
                ->count(),

            'total_kuota' => (clone $jadwal)
                ->sum('quota'),

            'sisa_kuota' => (clone $jadwal)
                ->sum('remaining_quota'),
        ];

        // Mengambil ulasan aktif destinasi milik pengelola
        $ulasan = M_UlasanWisata::query()
            ->whereHas('pemesanan', function ($query) use (
                $idDestinasi
            ) {

                $query->where(
                    'bookable_type',
                    'destination'
                )
                    ->whereIn(
                        'bookable_id',
                        $idDestinasi
                    );
            });

        // Ringkasan ulasan wisata
        $ringkasanUlasan = [

            'total_ulasan' => (clone $ulasan)
                ->count(),

            'rata_rata_rating' => round(
                (float) (clone $ulasan)->avg('rating'),
                1
            ),
        ];

        // Mengambil lima pemesanan terbaru
        $pemesananTerbaru = (clone $pemesanan)
            ->with(['user', 'bookable'])
            ->latest()
            ->take(5)
            ->get();

        // Menampilkan dashboard khusus pengelola tiket
        return view(
            'pengelola::dashboard-tiket',
            compact(
                'pengelola',
                'statistik',
                'grafikPenjualan',
                'ringkasanJadwal',
                'ringkasanUlasan',
                'pemesananTerbaru'
            )
        );
    }

    // REST API Dashboard Pengelola untuk mobile
    public function api(Request $request)
    {
        $data = $this->__invoke($request)->getData();

        return response()->json([
            'statistik' => $data['statistik'],
            'grafik_penjualan' => $data['grafikPenjualan'],
            'ringkasan_jadwal' => $data['ringkasanJadwal'],
            'ringkasan_ulasan' => $data['ringkasanUlasan'],
        ]);
    }
}