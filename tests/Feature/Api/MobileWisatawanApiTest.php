<?php

namespace Tests\Feature\Api;

use App\Models\Booking;
use App\Models\DestinationTicket;
use App\Models\TourPackage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MobileWisatawanApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_wisatawan_register_login_and_pengelola_guard(): void
    {
        $register = $this->postJson('/api/auth/register', [
            'name' => 'Eben Mobile',
            'email' => '  EbenMobile@Gmail.com ',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'phone' => '081234567890',
            'address' => 'Pandeglang Kota',
        ]);

        $register->assertCreated()
            ->assertJsonPath('user.email', 'ebenmobile@gmail.com')
            ->assertJsonPath('user.role', 'wisatawan')
            ->assertJsonStructure(['token', 'user' => ['id', 'name', 'email', 'role', 'phone', 'address']]);

        $token = $register->json('token');

        $this->withToken($token)
            ->getJson('/api/auth/me')
            ->assertOk()
            ->assertJsonPath('user.email', 'ebenmobile@gmail.com');

        // Pengelola must be rejected on mobile tourist login
        $pengelola = User::where('role', 'pengelola')->firstOrFail();
        $this->postJson('/api/auth/login', [
            'email' => $pengelola->email,
            'password' => 'password',
        ])->assertForbidden();
    }

    public function test_cbf_catalog_and_polymorphic_booking_payment_cancel_pdf_flow(): void
    {
        $wisatawan = User::where('role', 'wisatawan')->firstOrFail();
        $token = $wisatawan->createToken('mobile-test')->plainTextToken;

        // Modul 2: CBF search with query & interest chip
        $cbf = $this->getJson('/api/destinations?q=berenang+pasir&interests[]=Pantai');
        $cbf->assertOk()
            ->assertJsonPath('has_preferences', true)
            ->assertJsonStructure([
                'data' => [
                    ['id', 'name', 'price', 'recommendation_score', 'recommendation_reason', 'available_quota'],
                ],
            ]);

        $destination = DestinationTicket::active()->firstOrFail();
        $destSchedule = $destination->schedules()->available()->firstOrFail();
        $initialDestQuota = $destSchedule->remaining_quota;

        // Modul 3: Destination booking creates PENDING without decrementing quota
        $destBookingResp = $this->withToken($token)
            ->postJson("/api/destinations/{$destination->id}/bookings", [
                'schedule_id' => $destSchedule->id,
                'quantity' => 2,
            ]);
        $destBookingResp->assertCreated()
            ->assertJsonPath('data.status', 'PENDING')
            ->assertJsonPath('data.can_be_cancelled', true)
            ->assertJsonPath('data.bookable_type', 'destination');

        $this->assertEquals($initialDestQuota, $destSchedule->fresh()->remaining_quota);
        $destBookingId = $destBookingResp->json('data.id');

        // Modul 5: Confirm payment atomically -> PAID & decrement quota
        $payResp = $this->withToken($token)
            ->postJson("/api/bookings/{$destBookingId}/payment", [
                'payment_method' => 'QRIS',
            ]);
        $payResp->assertOk()
            ->assertJsonPath('data.status', 'PAID')
            ->assertJsonPath('data.can_be_cancelled', false)
            ->assertJsonPath('data.payment.payment_method', 'QRIS')
            ->assertJsonPath('data.payment.status', 'PAID');

        $this->assertEquals($initialDestQuota - 2, $destSchedule->fresh()->remaining_quota);

        // Modul 6: Cannot cancel PAID booking
        $this->withToken($token)
            ->postJson("/api/bookings/{$destBookingId}/cancel")
            ->assertUnprocessable();

        // Modul 6: E-Ticket JSON & %PDF-1.4 binary
        $this->withToken($token)
            ->getJson("/api/bookings/{$destBookingId}/ticket")
            ->assertOk()
            ->assertJsonPath('data.status', 'PAID');

        $pdfResp = $this->withToken($token)
            ->get("/api/bookings/{$destBookingId}/ticket.pdf");
        $pdfResp->assertOk()
            ->assertHeader('Content-Type', 'application/pdf');
        $this->assertStringStartsWith('%PDF-1.4', $pdfResp->getContent());

        // Modul 4 & 6: Tour booking PENDING -> CANCELLED without changing quota
        $tour = TourPackage::active()->firstOrFail();
        $tourSchedule = $tour->schedules()->available()->firstOrFail();
        $initialTourQuota = $tourSchedule->remaining_quota;

        $tourBookingResp = $this->withToken($token)
            ->postJson("/api/tours/{$tour->id}/bookings", [
                'schedule_id' => $tourSchedule->id,
                'quantity' => 1,
            ]);
        $tourBookingResp->assertCreated()
            ->assertJsonPath('data.bookable_type', 'tour')
            ->assertJsonPath('data.status', 'PENDING');

        $tourBookingId = $tourBookingResp->json('data.id');

        $this->withToken($token)
            ->postJson("/api/bookings/{$tourBookingId}/cancel")
            ->assertOk()
            ->assertJsonPath('data.status', 'CANCELLED')
            ->assertJsonPath('data.can_be_cancelled', false);

        $this->assertEquals($initialTourQuota, $tourSchedule->fresh()->remaining_quota);

        // Filter history by PAID
        $this->withToken($token)
            ->getJson('/api/bookings?status=PAID')
            ->assertOk()
            ->assertJsonCount(1, 'data');

        $this->assertDatabaseHas('bookings', ['id' => $destBookingId, 'status' => 'PAID']);
        $this->assertDatabaseHas('bookings', ['id' => $tourBookingId, 'status' => 'CANCELLED']);
    }
}
