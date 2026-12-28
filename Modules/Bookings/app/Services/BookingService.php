<?php

namespace Modules\Bookings\Services;

use App\Models\Booking;
use App\Models\Coupon;
use App\Models\DestinationTicket;
use App\Models\TourPackage;
use App\Models\User;
use App\Services\CouponService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class BookingService
{
    public function create(
        User $user,
        DestinationTicket|TourPackage $product,
        int $scheduleId,
        int $quantity,
        ?int $couponId = null
    ): Booking {
        abort_unless($user->role === 'wisatawan', 403);

        return DB::transaction(function () use ($user, $product, $scheduleId, $quantity, $couponId) {
            $product = $product->newQuery()->lockForUpdate()->findOrFail($product->id);
            if (! $product->is_active) {
                throw ValidationException::withMessages(['product' => 'Produk tidak aktif.']);
            }
            if ($product instanceof DestinationTicket && ! $product->isAvailableToPublic()) {
                throw ValidationException::withMessages(['product' => 'Destinasi belum dipublikasikan.']);
            }
            $schedule = $product->schedules()->lockForUpdate()->findOrFail($scheduleId);
            if (! $schedule->isBookable()) {
                throw ValidationException::withMessages(['schedule_id' => 'Jadwal tidak tersedia atau sudah lewat.']);
            }
            if ($quantity < 1 || $quantity > 10000 || $quantity > $schedule->remaining_quota) {
                throw ValidationException::withMessages(['quantity' => 'Jumlah peserta melebihi kuota tersedia atau tidak valid.']);
            }

            $subtotal = round((float) $product->price * $quantity, 2);
            $discount = 0.0;
            $total = $subtotal;
            $coupon = null;

            if ($couponId !== null) {
                $lockedUser = User::whereKey($user->id)->lockForUpdate()->firstOrFail();
                $coupon = Coupon::whereKey($couponId)->lockForUpdate()->firstOrFail();
                $productType = $product instanceof DestinationTicket ? 'destination' : 'tour';
                $calc = app(CouponService::class)->validateAndCalculate(
                    $lockedUser,
                    $coupon,
                    $productType,
                    $subtotal,
                );
                $discount = $calc['discount_amount'];
                $total = $calc['total_price'];
            }

            $booking = $user->bookings()->make([
                'booking_code' => 'PT-'.now()->format('ymd').'-'.strtoupper((string) Str::ulid()),
                'coupon_id' => $coupon?->id,
                'quantity' => $quantity,
                'subtotal_price' => $subtotal,
                'discount_amount' => $discount,
                'total_price' => $total,
                'status' => 'PENDING',
            ]);
            $booking->bookable()->associate($product);
            $booking->schedule()->associate($schedule);
            $booking->save();
            $booking->payment()->create([
                'payment_method' => $coupon?->payment_method ?? 'QRIS',
                'amount' => $booking->total_price,
                'status' => 'UNPAID',
            ]);

            return $booking;
        }, 3);
    }
}
