<?php

namespace Database\Seeders;

use App\Models\Coupon;
use App\Models\User;
use Illuminate\Database\Seeder;

class CouponSeeder extends Seeder
{
    public function run(): void
    {
        $owner = User::where('email', 'pengelola@example.com')->first()
            ?? User::where('role', 'pengelola')->first();

        if (! $owner) {
            return;
        }

        $now = now();

        $coupons = [
            [
                'code' => 'OVO50K',
                'title' => 'Diskon OVO Rp 50.000 Liburan Pandeglang',
                'terms' => 'Potongan langsung Rp 50.000 untuk minimal transaksi Rp 500.000 dengan metode pembayaran OVO.',
                'discount_type' => 'FIXED',
                'discount_value' => 50000,
                'max_discount' => null,
                'min_transaction' => 500000,
                'payment_method' => 'OVO',
                'applies_to' => 'ALL',
                'quota' => 50,
                'claimed_count' => 42,
                'valid_from' => $now->copy()->subDay(),
                'valid_until' => $now->copy()->addDays(60),
                'is_active' => true,
            ],
            [
                'code' => 'PANTAI20',
                'title' => 'Diskon 20% Tiket Destinasi Pantai & Alam',
                'terms' => 'Potongan 20% (maksimal Rp 50.000) khusus pemesanan tiket destinasi wisata dengan minimal transaksi Rp 50.000.',
                'discount_type' => 'PERCENT',
                'discount_value' => 20,
                'max_discount' => 50000,
                'min_transaction' => 50000,
                'payment_method' => null,
                'applies_to' => 'DESTINATION',
                'quota' => 100,
                'claimed_count' => 15,
                'valid_from' => $now->copy()->subDay(),
                'valid_until' => $now->copy()->addDays(60),
                'is_active' => true,
            ],
            [
                'code' => 'QRIS25K',
                'title' => 'Promo QRIS Paket Tur Rp 25.000',
                'terms' => 'Diskon Rp 25.000 khusus pemesanan paket tur wisata minimal transaksi Rp 300.000 via QRIS.',
                'discount_type' => 'FIXED',
                'discount_value' => 25000,
                'max_discount' => null,
                'min_transaction' => 300000,
                'payment_method' => 'QRIS',
                'applies_to' => 'TOUR',
                'quota' => 30,
                'claimed_count' => 8,
                'valid_from' => $now->copy()->subDay(),
                'valid_until' => $now->copy()->addDays(60),
                'is_active' => true,
            ],
        ];

        foreach ($coupons as $data) {
            Coupon::updateOrCreate(
                ['code' => $data['code']],
                $data + ['owner_id' => $owner->id]
            );
        }
    }
}
