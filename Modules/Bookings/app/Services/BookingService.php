<?php

namespace Modules\Bookings\Services;

use App\Models\Booking;
use App\Models\DestinationTicket;
use App\Models\TourPackage;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class BookingService
{
    public function create(User $user, DestinationTicket|TourPackage $product, int $scheduleId, int $quantity): Booking
    {
        abort_unless($user->role === 'wisatawan', 403);

        return DB::transaction(function () use ($user, $product, $scheduleId, $quantity) {
            $product = $product->newQuery()->lockForUpdate()->findOrFail($product->id);
            // Validasi bawaan kelompok
            if (! $product->is_active) {
                throw ValidationException::withMessages([
                    'product' => 'Produk tidak aktif.'
                ]);
            }

            // Validasi tambahan khusus UC-03
            if (
                $product instanceof DestinationTicket
                && !$product->isAvailableToPublic()
            ) {
                throw ValidationException::withMessages([
                    'product' => 'Destinasi belum dipublikasikan.'
                ]);
            }
            $schedule = $product->schedules()->lockForUpdate()->findOrFail($scheduleId);
            if (! $schedule->isBookable()) {
                throw ValidationException::withMessages(['schedule_id' => 'Jadwal tidak tersedia atau sudah lewat.']);
            }
            if ($quantity < 1 || $quantity > 10000 || $quantity > $schedule->remaining_quota) {
                throw ValidationException::withMessages(['quantity' => 'Jumlah peserta melebihi kuota tersedia atau tidak valid.']);
            }
            $booking = $user->bookings()->make([
                'booking_code' => 'PT-'.now()->format('ymd').'-'.strtoupper((string) Str::ulid()),
                'quantity' => $quantity, 'total_price' => round($product->price * $quantity, 2), 'status' => 'PENDING',
            ]);
            $booking->bookable()->associate($product);
            $booking->schedule()->associate($schedule);
            $booking->save();
            $booking->payment()->create(['payment_method' => 'QRIS', 'amount' => $booking->total_price, 'status' => 'UNPAID']);

            return $booking;
        }, 3);
    }
}
