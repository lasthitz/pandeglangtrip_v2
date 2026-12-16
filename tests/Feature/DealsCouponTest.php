<?php

namespace Tests\Feature;

use App\Models\Coupon;
use App\Models\DestinationTicket;
use App\Models\TourPackage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DealsCouponTest extends TestCase
{
    use RefreshDatabase;

    public function test_pengelola_can_manage_coupons_crud_with_owner_isolation(): void
    {
        $owner = User::where('role', 'pengelola')->firstOrFail();
        $otherOwner = User::create([
            'name' => 'Pengelola Lain',
            'email' => 'other-pengelola@example.com',
            'password' => 'password',
            'role' => 'pengelola',
        ]);
        $wisatawan = User::where('role', 'wisatawan')->firstOrFail();

        // Wisatawan tidak diizinkan mengakses halaman pengelola deals
        $this->actingAs($wisatawan)
            ->get(route('pengelola.coupons.index'))
            ->assertForbidden();

        // Create coupon
        $this->actingAs($owner)
            ->post(route('pengelola.coupons.store'), [
                'code' => 'liburan10',
                'title' => 'Diskon 10% Liburan Pandeglang',
                'terms' => 'Minimal transaksi Rp 50.000.',
                'discount_type' => 'PERCENT',
                'discount_value' => 10,
                'max_discount' => 30000,
                'min_transaction' => 50000,
                'payment_method' => 'QRIS',
                'applies_to' => 'ALL',
                'quota' => 25,
                'valid_from' => now()->subHour()->format('Y-m-d\TH:i'),
                'valid_until' => now()->addDays(15)->format('Y-m-d\TH:i'),
                'is_active' => 1,
            ])
            ->assertRedirect(route('pengelola.coupons.index'));

        $coupon = Coupon::where('code', 'LIBURAN10')->firstOrFail();
        $this->assertEquals($owner->id, $coupon->owner_id);
        $this->assertEquals('QRIS', $coupon->payment_method);

        // Other owner isolation -> 404
        $this->actingAs($otherOwner)
            ->get(route('pengelola.coupons.edit', $coupon))
            ->assertNotFound();

        // Update & toggle
        $this->actingAs($owner)
            ->put(route('pengelola.coupons.update', $coupon), [
                'code' => 'LIBURAN15',
                'title' => 'Diskon 15% Liburan Pandeglang',
                'terms' => 'Berlaku semua kanal.',
                'discount_type' => 'PERCENT',
                'discount_value' => 15,
                'max_discount' => 45000,
                'min_transaction' => 50000,
                'payment_method' => '',
                'applies_to' => 'ALL',
                'quota' => 30,
                'valid_from' => now()->subHour()->format('Y-m-d\TH:i'),
                'valid_until' => now()->addDays(20)->format('Y-m-d\TH:i'),
                'is_active' => 1,
            ])
            ->assertRedirect(route('pengelola.coupons.index'));

        $coupon->refresh();
        $this->assertEquals('LIBURAN15', $coupon->code);
        $this->assertNull($coupon->payment_method);

        $this->actingAs($owner)
            ->patch(route('pengelola.coupons.toggle', $coupon))
            ->assertRedirect();
        $this->assertFalse($coupon->fresh()->is_active);

        // Hapus kupon yang belum pernah diklaim harus berhasil
        $this->actingAs($owner)
            ->delete(route('pengelola.coupons.destroy', $coupon))
            ->assertRedirect();
        $this->assertDatabaseMissing('coupons', ['id' => $coupon->id]);

        // Kupon yang sudah diklaim tidak boleh dihapus
        $seeded = Coupon::where('code', 'OVO50K')->firstOrFail();
        $this->actingAs($owner)
            ->delete(route('pengelola.coupons.destroy', $seeded))
            ->assertSessionHasErrors('coupon');
    }

    public function test_mobile_api_claim_coupon_validation_duplicate_and_exhausted(): void
    {
        $owner = User::where('role', 'pengelola')->firstOrFail();
        $wisatawan = User::where('role', 'wisatawan')->firstOrFail();
        $token = $wisatawan->createToken('mobile-deals')->plainTextToken;

        // Katalog publik /api/deals menampilkan kupon seeded
        $this->getJson('/api/deals')
            ->assertOk()
            ->assertJsonStructure([
                'data' => [
                    ['id', 'code', 'title', 'discount_type', 'discount_value', 'min_transaction', 'remaining_quota', 'is_claimable'],
                ],
            ]);

        $coupon = Coupon::where('code', 'PANTAI20')->firstOrFail();
        $initialClaimed = $coupon->claimed_count;

        // Klaim kupon pertama berhasil dan tersimpan di tabel users
        $this->withToken($token)
            ->postJson("/api/deals/{$coupon->id}/claim")
            ->assertOk()
            ->assertJsonPath('data.code', 'PANTAI20')
            ->assertJsonPath('data.is_claimed_by_user', true)
            ->assertJsonPath('data.user_coupon_status', 'CLAIMED');

        $wisatawan->refresh();
        $this->assertEquals($coupon->id, $wisatawan->coupon_id);
        $this->assertEquals('CLAIMED', $wisatawan->coupon_status);
        $this->assertEquals($initialClaimed + 1, $coupon->fresh()->claimed_count);

        // GET /api/my-coupon mengembalikan kupon yang diklaim
        $this->withToken($token)
            ->getJson('/api/my-coupon')
            ->assertOk()
            ->assertJsonPath('data.code', 'PANTAI20')
            ->assertJsonPath('coupon_status', 'CLAIMED');

        // Klaim ganda ditolak
        $this->withToken($token)
            ->postJson("/api/deals/{$coupon->id}/claim")
            ->assertStatus(422)
            ->assertJsonValidationErrors('coupon');

        // Kupon kuota habis ditolak
        $exhausted = Coupon::create([
            'owner_id' => $owner->id,
            'code' => 'HABIS10',
            'title' => 'Kupon Kuota Habis',
            'discount_type' => 'FIXED',
            'discount_value' => 10000,
            'min_transaction' => 0,
            'applies_to' => 'ALL',
            'quota' => 5,
            'claimed_count' => 5,
            'valid_from' => now()->subDay(),
            'valid_until' => now()->addDays(5),
            'is_active' => true,
        ]);

        $this->withToken($token)
            ->postJson("/api/deals/{$exhausted->id}/claim")
            ->assertStatus(422)
            ->assertJsonValidationErrors('coupon');
    }

    public function test_coupon_terms_enforcement_discount_calculation_and_atomic_payment_usage(): void
    {
        $wisatawan = User::where('role', 'wisatawan')->firstOrFail();
        $token = $wisatawan->createToken('mobile-checkout')->plainTextToken;

        // OVO50K: FIXED 50.000, min_transaction 500.000, payment_method OVO, applies_to ALL
        $ovoCoupon = Coupon::where('code', 'OVO50K')->firstOrFail();

        $this->withToken($token)
            ->postJson("/api/deals/{$ovoCoupon->id}/claim")
            ->assertOk();

        // Pantai Carita harga Rp 25.000 x 2 = Rp 50.000 (< min 500.000 -> ditolak)
        $dest = DestinationTicket::where('name', 'Pantai Carita')->firstOrFail();
        $destSchedule = $dest->schedules()->firstOrFail();

        $this->withToken($token)
            ->postJson("/api/destinations/{$dest->id}/bookings", [
                'schedule_id' => $destSchedule->id,
                'quantity' => 2,
                'coupon_id' => $ovoCoupon->id,
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors('coupon_id');

        // Ujung Kulon Explorer harga Rp 750.000 x 1 (>= min 500.000 -> subtotal 750k, diskon 50k, total 700k)
        $tour = TourPackage::where('name', 'Ujung Kulon Explorer')->firstOrFail();
        $tourSchedule = $tour->schedules()->firstOrFail();
        $initialQuota = $tourSchedule->remaining_quota;

        $bookingRes = $this->withToken($token)
            ->postJson("/api/tours/{$tour->id}/bookings", [
                'schedule_id' => $tourSchedule->id,
                'quantity' => 1,
                'coupon_id' => $ovoCoupon->id,
            ])
            ->assertCreated()
            ->assertJsonPath('data.status', 'PENDING')
            ->assertJsonPath('data.subtotal_price', 750000)
            ->assertJsonPath('data.discount_amount', 50000)
            ->assertJsonPath('data.total_price', 700000)
            ->assertJsonPath('data.coupon.code', 'OVO50K');

        $bookingId = $bookingRes->json('data.id');

        // Pembayaran dengan kanal selain OVO (mis. QRIS) wajib ditolak
        $this->withToken($token)
            ->postJson("/api/bookings/{$bookingId}/payment", [
                'payment_method' => 'QRIS',
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors('payment_method');

        // Kuota & status kupon masih belum berubah sebelum kanal valid dikonfirmasi
        $this->assertEquals($initialQuota, $tourSchedule->fresh()->remaining_quota);
        $this->assertEquals('CLAIMED', $wisatawan->fresh()->coupon_status);

        // Pembayaran memakai kanal OVO berhasil atomik: status PAID, kuota berkurang, user.coupon_status = USED
        $this->withToken($token)
            ->postJson("/api/bookings/{$bookingId}/payment", [
                'payment_method' => 'OVO',
            ])
            ->assertOk()
            ->assertJsonPath('data.status', 'PAID')
            ->assertJsonPath('data.payment.payment_method', 'OVO')
            ->assertJsonPath('data.payment.amount', 700000);

        $this->assertEquals($initialQuota - 1, $tourSchedule->fresh()->remaining_quota);
        $this->assertEquals('USED', $wisatawan->fresh()->coupon_status);
    }

    public function test_public_homepage_deals_get_app_and_web_coupon_claim_and_checkout(): void
    {
        $this->withoutVite();

        // Guest dapat melihat halaman utama (sebelum login) beserta Deals & Unduh App
        $this->get('/')
            ->assertOk()
            ->assertSee('OVO50K')
            ->assertSee('Masuk untuk Klaim')
            ->assertSee('Unduh App')
            ->assertSee('/mobile');

        // Halaman publik /deals beserta filter berfungsi normal
        $this->get('/deals')
            ->assertOk()
            ->assertSee('OVO50K')
            ->assertSee('PANTAI20');

        $this->get('/deals?applies_to=ALL&payment_method=OVO')
            ->assertOk()
            ->assertSee('OVO50K');

        // Guest mencoba POST klaim langsung -> diarahkan ke login
        $ovoCoupon = Coupon::where('code', 'OVO50K')->firstOrFail();
        $this->post(route('deals.claim', $ovoCoupon))
            ->assertRedirect(route('login'));

        // Wisatawan yang login dapat mengklaim kupon via web dan menerapkannya saat checkout web
        $wisatawan = User::where('role', 'wisatawan')->firstOrFail();

        $this->actingAs($wisatawan)
            ->from('/deals')
            ->post(route('deals.claim', $ovoCoupon))
            ->assertRedirect('/deals');

        $wisatawan->refresh();
        $this->assertEquals($ovoCoupon->id, $wisatawan->coupon_id);
        $this->assertEquals('CLAIMED', $wisatawan->coupon_status);

        $tour = TourPackage::where('name', 'Ujung Kulon Explorer')->firstOrFail();
        $tourSchedule = $tour->schedules()->firstOrFail();

        $response = $this->actingAs($wisatawan)->post(route('bookings.tours.store', $tour), [
            'schedule_id' => $tourSchedule->id,
            'quantity' => 1,
            'coupon_id' => $ovoCoupon->id,
        ]);

        $response->assertRedirect();
        $paymentUrl = $response->headers->get('Location');
        $this->assertNotNull($paymentUrl);

        $this->actingAs($wisatawan)
            ->get($paymentUrl)
            ->assertOk()
            ->assertSee('OVO50K')
            ->assertSee('50.000')
            ->assertSee('700.000');
    }
}
