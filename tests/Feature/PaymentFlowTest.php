<?php

namespace Tests\Feature;

use App\Models\DestinationTicket;
use App\Models\Payment;
use App\Models\TourPackage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Bookings\Services\BookingService;
use Modules\Payments\Services\PaymentService;
use Tests\TestCase;

class PaymentFlowTest extends TestCase
{
    use RefreshDatabase;

    private function book($product, int $quantity = 2)
    {
        $user = User::where('role', 'wisatawan')->firstOrFail();

        return app(BookingService::class)->create($user, $product, $product->schedules()->available()->firstOrFail()->id, $quantity);
    }

    public function test_payment_both_products_is_atomic_and_cannot_repeat(): void
    {
        $this->withoutVite();
        foreach ([DestinationTicket::firstOrFail(), TourPackage::firstOrFail()] as $product) {
            $booking = $this->book($product);
            $quota = $booking->schedule->remaining_quota;
            $this->actingAs($booking->user);
            $this->get(route('payments.success', $booking))->assertNotFound();
            $this->post(route('payments.confirm', $booking), ['payment_method' => 'DANA', 'amount' => 1])->assertSessionHasNoErrors()->assertRedirect(route('payments.success', $booking));
            $booking->refresh();
            $this->assertSame('PAID', $booking->status);
            $this->assertSame('PAID', $booking->payment->status);
            $this->assertSame('DANA', $booking->payment->payment_method);
            $this->assertNotNull($booking->payment->paid_at);
            $this->assertEquals($quota - 2, $booking->schedule->remaining_quota);
            $this->get(route('payments.success', $booking))->assertOk()->assertSee('Sampai jumpa di Pandeglang');
            $this->post(route('payments.confirm', $booking), ['payment_method' => 'OVO'])->assertSessionHasErrors('payment');
            $this->assertEquals($quota - 2, $booking->schedule->fresh()->remaining_quota);
        }
    }

    public function test_competing_pending_bookings_cannot_oversell(): void
    {
        $product = DestinationTicket::firstOrFail();
        $schedule = $product->schedules()->available()->firstOrFail();
        $schedule->update(['remaining_quota' => 2]);
        $first = $this->book($product);
        $second = $this->book($product);
        $this->actingAs($first->user)->post(route('payments.confirm', $first), ['payment_method' => 'QRIS'])->assertSessionHasNoErrors();
        $this->post(route('payments.confirm', $second), ['payment_method' => 'QRIS'])->assertSessionHasErrors('payment');
        $this->assertEquals(0, $schedule->fresh()->remaining_quota);
        $this->assertSame('PENDING', $second->fresh()->status);
        $this->assertSame('UNPAID', $second->payment->status);
        $this->assertNull($second->payment->paid_at);
    }

    public function test_failure_rolls_back_quota_payment_and_booking(): void
    {
        $booking = $this->book(DestinationTicket::firstOrFail());
        $quota = $booking->schedule->remaining_quota;
        Payment::updating(function () {
            throw new \RuntimeException('Simulated write failure');
        });
        try {
            app(PaymentService::class)->confirm($booking->user, $booking, 'QRIS');
            $this->fail('Expected failure');
        } catch (\RuntimeException $error) {
            $this->assertSame('Simulated write failure', $error->getMessage());
        } finally {
            Payment::flushEventListeners();
        }
        $booking->refresh();
        $this->assertEquals($quota, $booking->schedule->remaining_quota);
        $this->assertSame('PENDING', $booking->status);
        $this->assertSame('UNPAID', $booking->payment->status);
        $this->assertNull($booking->payment->paid_at);
    }

    public function test_method_ownership_cancelled_and_unavailable_schedule_checks(): void
    {
        $booking = $this->book(DestinationTicket::firstOrFail());
        $url = route('payments.confirm', $booking);
        $user = $booking->user;
        $this->post($url, ['payment_method' => 'QRIS'])->assertRedirect('/login');
        $this->actingAs($booking->bookable->owner)->post($url, ['payment_method' => 'QRIS'])->assertForbidden();
        $this->actingAs(User::factory()->create())->post($url, ['payment_method' => 'QRIS'])->assertNotFound();
        $this->actingAs($user)->post($url, ['payment_method' => 'CASH'])->assertSessionHasErrors('payment_method');
        $booking->schedule->update(['is_active' => false]);
        $this->post($url, ['payment_method' => 'QRIS'])->assertSessionHasErrors('payment');
        $booking->update(['status' => 'CANCELLED']);
        $this->post($url, ['payment_method' => 'QRIS'])->assertSessionHasErrors('payment');
        $this->assertSame('UNPAID', $booking->payment->fresh()->status);
    }
}
