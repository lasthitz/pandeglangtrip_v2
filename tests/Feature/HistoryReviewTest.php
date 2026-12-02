<?php

namespace Tests\Feature;

use App\Models\DestinationTicket;
use App\Models\TourPackage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Bookings\Services\BookingService;
use Modules\Payments\Services\PaymentService;
use Tests\TestCase;

class HistoryReviewTest extends TestCase
{
    use RefreshDatabase;

    private function book($product)
    {
        return app(BookingService::class)->create(User::where('role', 'wisatawan')->firstOrFail(), $product, $product->schedules()->available()->firstOrFail()->id, 1);
    }

    public function test_history_detail_paid_reviews_update_and_public_display(): void
    {
        $this->withoutVite();
        foreach ([DestinationTicket::firstOrFail(), TourPackage::firstOrFail()] as $product) {
            $booking = $this->book($product);
            $this->actingAs($booking->user);
            $this->get('/dashboard')->assertOk()
                ->assertSee('Pesanan Saya')
                ->assertSee('Riwayat Pemesanan')
                ->assertSee(route('bookings.index'));
            $this->get('/bookings')->assertOk()->assertSee($booking->booking_code);
            $this->get(route('bookings.show', $booking))->assertOk()->assertDontSee('Simpan ulasan');
            $this->post(route('reviews.store', $booking), ['rating' => 5, 'comment' => 'Lovely'])->assertForbidden();
            app(PaymentService::class)->confirm($booking->user, $booking, 'GOPAY');
            $this->get(route('bookings.show', $booking))->assertOk()->assertSee('Simpan ulasan');
            $this->post(route('reviews.store', $booking), ['rating' => 6])->assertSessionHasErrors('rating');
            $this->post(route('reviews.store', $booking), ['rating' => 5, 'comment' => 'Lovely local trip'])->assertSessionHasNoErrors();
            $this->post(route('reviews.store', $booking), ['rating' => 4, 'comment' => 'Updated review', 'reviewable_id' => 9999])->assertSessionHasNoErrors();
            $reviews = $product->reviews()->where('user_id', $booking->user_id);
            $this->assertEquals(1, $reviews->count());
            $this->assertEquals(4, $reviews->first()->rating);
            $this->get(route($booking->bookable_type === 'tour' ? 'tours.show' : 'destinations.show', $product))->assertOk()->assertSee('Updated review');
            $this->post(route('bookings.cancel', $booking))->assertSessionHasErrors('booking');
            $this->actingAs(User::factory()->create());
            $this->get('/bookings')->assertOk()->assertDontSee($booking->booking_code);
            $this->get(route('bookings.show', $booking))->assertNotFound();
            $this->post(route('reviews.store', $booking), ['rating' => 5])->assertNotFound();
            $this->post(route('bookings.cancel', $booking))->assertNotFound();
            $this->actingAs($product->owner);
            $this->delete(route('pengelola.'.($booking->bookable_type === 'tour' ? 'tours' : 'destinations').'.destroy', $product))->assertSessionHasErrors('product');
            $this->delete(route('pengelola.'.($booking->bookable_type === 'tour' ? 'tours' : 'destinations').'.schedules.destroy', [$product, $booking->schedule]))->assertSessionHasErrors('schedule');
        }
    }

    public function test_pending_cancellation_does_not_change_stock_and_blocks_payment(): void
    {
        $this->withoutVite();
        $booking = $this->book(DestinationTicket::firstOrFail());
        $quota = $booking->schedule->remaining_quota;
        $this->actingAs($booking->user)->post(route('bookings.cancel', $booking))->assertSessionHasNoErrors()->assertRedirect(route('bookings.show', $booking));
        $this->assertSame('CANCELLED', $booking->fresh()->status);
        $this->assertSame('FAILED', $booking->payment->fresh()->status);
        $this->assertEquals($quota, $booking->schedule->fresh()->remaining_quota);
        $this->post(route('payments.confirm', $booking), ['payment_method' => 'QRIS'])->assertSessionHasErrors('payment');
        $this->post(route('reviews.store', $booking), ['rating' => 5])->assertForbidden();
        $this->get('/bookings?status=CANCELLED')->assertOk()->assertSee($booking->booking_code);
    }

    public function test_guest_and_pengelola_cannot_access_traveler_history_or_review(): void
    {
        $booking = $this->book(DestinationTicket::firstOrFail());
        $this->get('/bookings')->assertRedirect('/login');
        $this->get(route('bookings.show', $booking))->assertRedirect('/login');
        $this->post(route('reviews.store', $booking), ['rating' => 5])->assertRedirect('/login');
        $this->actingAs($booking->bookable->owner);
        $this->get('/bookings')->assertForbidden();
        $this->get(route('bookings.show', $booking))->assertForbidden();
        $this->post(route('reviews.store', $booking), ['rating' => 5])->assertForbidden();
    }

    public function test_paid_booking_generates_downloadable_pdf_ticket_and_model_helpers(): void
    {
        $booking = $this->book(DestinationTicket::firstOrFail());
        $this->assertTrue($booking->canBeCancelled());
        $this->assertFalse($booking->payment->isPaid());

        $this->actingAs($booking->user);
        $this->get(route('bookings.ticket.pdf', $booking))->assertNotFound();

        app(PaymentService::class)->confirm($booking->user, $booking, 'QRIS');
        $booking->refresh();

        $this->assertFalse($booking->canBeCancelled());
        $this->assertTrue($booking->payment->isPaid());

        $response = $this->get(route('bookings.ticket.pdf', $booking))->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $response->headers->get('Content-Type'));
        $content = $response->getContent();
        $this->assertStringStartsWith('%PDF-1.4', $content);
        $this->assertStringContainsString($booking->booking_code, $content);
        $this->assertStringContainsString('TERBAYAR', $content);
    }
}
