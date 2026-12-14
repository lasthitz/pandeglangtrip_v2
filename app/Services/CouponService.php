<?php

namespace App\Services;

use App\Models\Coupon;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CouponService
{
    /**
     * Klaim kupon promo oleh wisatawan dan simpan status pada record user.
     */
    public function claim(User $user, Coupon $coupon): Coupon
    {
        abort_unless($user->isWisatawan(), 403);

        return DB::transaction(function () use ($user, $coupon) {
            $lockedUser = User::whereKey($user->id)->lockForUpdate()->firstOrFail();
            $lockedCoupon = Coupon::whereKey($coupon->id)->lockForUpdate()->firstOrFail();

            $now = now();
            if (! $lockedCoupon->is_active || $lockedCoupon->valid_from->gt($now) || $lockedCoupon->valid_until->lt($now)) {
                throw ValidationException::withMessages([
                    'coupon' => ['Kupon promo tidak aktif atau di luar masa berlaku.'],
                ]);
            }

            if ($lockedUser->coupon_id === $lockedCoupon->id && $lockedUser->coupon_status === 'CLAIMED') {
                throw ValidationException::withMessages([
                    'coupon' => ['Anda sudah mengklaim kupon ini dan masih siap digunakan.'],
                ]);
            }

            if ($lockedUser->coupon_id === $lockedCoupon->id && $lockedUser->coupon_status === 'USED') {
                throw ValidationException::withMessages([
                    'coupon' => ['Kupon ini sudah pernah Anda gunakan untuk transaksi lunas.'],
                ]);
            }

            if ($lockedCoupon->remainingQuota() <= 0) {
                throw ValidationException::withMessages([
                    'coupon' => ['Kuota klaim kupon promo ini sudah habis.'],
                ]);
            }

            $lockedCoupon->increment('claimed_count');
            $lockedUser->update([
                'coupon_id' => $lockedCoupon->id,
                'coupon_status' => 'CLAIMED',
                'coupon_claimed_at' => $now,
            ]);

            return $lockedCoupon->fresh();
        }, 3);
    }

    /**
     * Validasi syarat & ketentuan kupon serta hitung nominal potongan harga.
     *
     * @return array{subtotal_price: float, discount_amount: float, total_price: float, coupon: Coupon}
     */
    public function validateAndCalculate(
        User $user,
        Coupon $coupon,
        string $productType,
        float $subtotal,
        ?string $paymentMethod = null
    ): array {
        abort_unless($user->isWisatawan(), 403);

        if ((int) $user->coupon_id !== (int) $coupon->id || $user->coupon_status !== 'CLAIMED') {
            throw ValidationException::withMessages([
                'coupon_id' => ['Kupon belum diklaim pada akun Anda atau sudah terpakai.'],
            ]);
        }

        $now = now();
        if (! $coupon->is_active || $coupon->valid_from->gt($now) || $coupon->valid_until->lt($now)) {
            throw ValidationException::withMessages([
                'coupon_id' => ['Masa berlaku kupon sudah berakhir atau dinonaktifkan.'],
            ]);
        }

        $normalizedType = strtolower($productType) === 'tour' ? 'TOUR' : 'DESTINATION';
        if ($coupon->applies_to !== 'ALL' && $coupon->applies_to !== $normalizedType) {
            $scopeLabel = $coupon->applies_to === 'DESTINATION' ? 'Tiket Destinasi' : 'Paket Tur';
            throw ValidationException::withMessages([
                'coupon_id' => ["Kupon {$coupon->code} hanya berlaku untuk {$scopeLabel}."],
            ]);
        }

        $minTx = (float) $coupon->min_transaction;
        if ($subtotal < $minTx) {
            throw ValidationException::withMessages([
                'coupon_id' => [
                    'Minimal transaksi Rp '.number_format($minTx, 0, ',', '.')." belum terpenuhi untuk kupon {$coupon->code}.",
                ],
            ]);
        }

        if ($paymentMethod !== null && $coupon->payment_method !== null && $coupon->payment_method !== $paymentMethod) {
            throw ValidationException::withMessages([
                'payment_method' => [
                    "Kupon {$coupon->code} mewajibkan metode pembayaran {$coupon->payment_method}.",
                ],
            ]);
        }

        $discount = 0.0;
        if ($coupon->discount_type === 'PERCENT') {
            $discount = $subtotal * ((float) $coupon->discount_value / 100.0);
            if ($coupon->max_discount !== null && (float) $coupon->max_discount > 0) {
                $discount = min($discount, (float) $coupon->max_discount);
            }
        } else {
            $discount = (float) $coupon->discount_value;
        }

        $discount = round(min($subtotal, max(0.0, $discount)), 2);
        $total = round(max(0.0, $subtotal - $discount), 2);

        return [
            'subtotal_price' => round($subtotal, 2),
            'discount_amount' => $discount,
            'total_price' => $total,
            'coupon' => $coupon,
        ];
    }
}
