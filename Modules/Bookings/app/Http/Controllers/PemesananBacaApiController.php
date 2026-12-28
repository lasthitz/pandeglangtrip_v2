<?php

namespace Modules\Bookings\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\DestinationTicketSchedule;
use App\Models\TourSchedule;
use Illuminate\Http\Request;

class PemesananBacaApiController extends Controller
{
    // Menampilkan daftar pemesanan milik wisatawan.
    public function index(Request $request)
    {
        $user = $request->user();

        abort_unless(
            $user && $user->role === 'wisatawan',
            403,
            'Akses hanya diberikan kepada wisatawan.'
        );

        $data = $request->validate([
            'status' => 'nullable|in:PENDING,PAID,CANCELLED',
        ]);

        $bookings = $user->bookings()
            ->with([
                'bookable',
                'schedule',
                'payment',
            ])
            ->when(
                $data['status'] ?? null,
                fn ($query, $status) =>
                    $query->where('status', $status)
            )
            ->latest()
            ->get();

        return response()->json([
            'message' => 'Daftar pemesanan berhasil diambil.',

            'data' => $bookings
                ->map(fn ($booking) =>
                    $this->formatPemesanan($booking, $user->name)
                )
                ->values(),
        ]);
    }

    // Menampilkan detail pemesanan.
    public function show(
        Request $request,
        Booking $booking
    ) {
        $user = $request->user();

        abort_unless(
            $user && $user->role === 'wisatawan',
            403,
            'Akses hanya diberikan kepada wisatawan.'
        );

        // Memastikan wisatawan hanya dapat melihat
        // pemesanan miliknya sendiri.
        abort_unless(
            (int) $booking->user_id === (int) $user->id,
            404,
            'Pemesanan tidak ditemukan.'
        );

        $booking->load([
            'bookable',
            'schedule',
            'payment',
        ]);

        return response()->json([
            'message' => 'Detail pemesanan berhasil diambil.',

            'data' => $this->formatPemesanan(
                $booking,
                $user->name
            ),
        ]);
    }

    // Format data sesuai BookingModel Flutter.
    private function formatPemesanan(
        Booking $booking,
        string $namaWisatawan
    ): array
    {
        $product = $booking->bookable;

        $schedule = $booking->schedule;

        $payment = $booking->payment;

        return [
            'id' => $booking->id,

            'booking_code' => $booking->booking_code,

            'bookable_type' => $booking->bookable_type,

            'bookable_id' => $booking->bookable_id,

            'schedule_type' => $booking->schedule_type,

            'schedule_id' => $booking->schedule_id,

            'quantity' => (int) $booking->quantity,

            'total_price' => (float) $booking->total_price,

            'status' => $booking->status,

            'created_at' =>
                $booking->created_at?->toIso8601String(),

            'user_name' => $namaWisatawan,

            // Informasi destinasi atau paket wisata.
            'bookable' => $product ? [
                'id' => $product->id,

                'name' => $product->name,

                'location' =>
                    $product->location ?? 'Pandeglang, Banten',

                'price' => (float) $product->price,

                'image_url' => $product->image_url,

                'duration' => $product->duration ?? null,

                'guide_name' => $product->guide_name ?? null,
            ] : null,

            // Informasi jadwal kunjungan.
            'schedule' => $schedule ? [
                'id' => $schedule->id,

                'label' => $schedule->label,

                'visit_date' =>
                    $schedule instanceof DestinationTicketSchedule
                        ? $schedule->visit_date?->toDateString()
                        : null,

                'start_date' =>
                    $schedule instanceof TourSchedule
                        ? $schedule->start_date?->toDateString()
                        : null,

                'end_date' =>
                    $schedule instanceof TourSchedule
                        ? $schedule->end_date?->toDateString()
                        : null,

                'remaining_quota' =>
                    (int) $schedule->remaining_quota,
            ] : null,

            // Informasi pembayaran yang sudah tersimpan.
            'payment' => $payment ? [
                'id' => $payment->id,

                'payment_method' => $payment->payment_method,

                'amount' => (float) $payment->amount,

                'status' => $payment->status,

                'paid_at' =>
                    $payment->paid_at?->toIso8601String(),
            ] : null,
        ];
    }
}