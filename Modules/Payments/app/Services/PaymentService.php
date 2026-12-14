<?php

namespace Modules\Payments\Services;

use App\Models\Booking;
use App\Models\Coupon;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PaymentService
{
    public function confirm(User $user, Booking $booking, string $method): Booking
    {
        abort_unless($user->role === 'wisatawan', 403);
        if (! in_array($method, Payment::METHODS, true)) {
            throw ValidationException::withMessages(['payment_method' => 'Metode pembayaran tidak valid.']);
        }

        return DB::transaction(function () use ($user, $booking, $method) {
            $booking = Booking::where('user_id', $user->id)->lockForUpdate()->findOrFail($booking->id);
            if ($booking->status !== 'PENDING') {
                throw ValidationException::withMessages(['payment' => 'Pemesanan sudah dibayar atau dibatalkan.']);
            }
            $product = $booking->bookable()->lockForUpdate()->firstOrFail();
            $schedule = $product->schedules()->lockForUpdate()->findOrFail($booking->schedule_id);
            if ($booking->schedule_type !== $schedule->getMorphClass()) {
                throw ValidationException::withMessages(['payment' => 'Jadwal pemesanan tidak valid.']);
            }
            $payment = $booking->payment()->lockForUpdate()->firstOrFail();
            if ($payment->status !== 'UNPAID' || (string) $payment->amount !== (string) $booking->total_price) {
                throw ValidationException::withMessages(['payment' => 'Pembayaran tidak dapat dikonfirmasi.']);
            }
            if (! $product->is_active || ! $schedule->isBookable()) {
                throw ValidationException::withMessages(['payment' => 'Produk atau jadwal tidak lagi tersedia.']);
            }
            if ($booking->quantity < 1 || $booking->quantity > $schedule->remaining_quota) {
                throw ValidationException::withMessages(['payment' => 'Kuota tidak mencukupi. Pilih jadwal lain atau batalkan pemesanan ini.']);
            }

            if ($booking->coupon_id !== null) {
                $coupon = Coupon::whereKey($booking->coupon_id)->lockForUpdate()->first();
                if ($coupon && $coupon->payment_method !== null && $coupon->payment_method !== $method) {
                    throw ValidationException::withMessages([
                        'payment_method' => ["Kupon {$coupon->code} mewajibkan pembayaran menggunakan kanal {$coupon->payment_method}."],
                    ]);
                }

                $lockedUser = User::whereKey($user->id)->lockForUpdate()->firstOrFail();
                if ($lockedUser->coupon_id === $booking->coupon_id && $lockedUser->coupon_status === 'CLAIMED') {
                    $lockedUser->update(['coupon_status' => 'USED']);
                }
            }

            // All rows remain locked until these changes commit together.
            $schedule->decrement('remaining_quota', $booking->quantity);
            $payment->update(['payment_method' => $method, 'status' => 'PAID', 'paid_at' => now()]);
            $booking->update(['status' => 'PAID']);

            return $booking->load(['bookable', 'schedule', 'payment', 'coupon']);
        }, 3);
    }
}
