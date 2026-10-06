<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\DestinationTicket;
use App\Models\TourPackage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_booking_both_products_creates_pending_payment_without_changing_stock(): void
    {
        $this->withoutVite();
        $user = User::where('role', 'wisatawan')->firstOrFail();
        $this->actingAs($user);
        foreach ([DestinationTicket::class => 'destinations', TourPackage::class => 'tours'] as $model => $kind) {
            $product = $model::firstOrFail();
            $schedule = $product->schedules()->available()->firstOrFail();
            $quota = $schedule->remaining_quota;
            $this->get('/'.$kind.'/'.$product->id)->assertOk()->assertSee('Pesan perjalanan');
            $this->post('/'.$kind.'/'.$product->id.'/bookings', ['schedule_id' => $schedule->id, 'quantity' => 2, 'total_price' => 1, 'user_id' => 9999, 'status' => 'PAID'])->assertSessionHasNoErrors();
            $booking = Booking::latest('id')->firstOrFail();
            $this->assertSame('PENDING', $booking->status);
            $this->assertSame('UNPAID', $booking->payment->status);
            $this->assertNull($booking->payment->paid_at);
            $this->assertEquals($user->id, $booking->user_id);
            $this->assertEquals($product->price * 2, $booking->total_price);
            $this->assertEquals($quota, $schedule->fresh()->remaining_quota);
            $this->get('/bookings/'.$booking->id.'/payment')->assertOk()->assertSee($booking->booking_code);
            $other = User::factory()->create();
            $this->actingAs($other)->get('/bookings/'.$booking->id.'/payment')->assertNotFound();
            $this->actingAs($user);
        }
    }

    public function test_invalid_stock_schedule_and_access_are_rejected(): void
    {
        $user = User::where('role', 'wisatawan')->firstOrFail();
        $product = DestinationTicket::firstOrFail();
        $schedule = $product->schedules()->available()->firstOrFail();
        $url = '/destinations/'.$product->id.'/bookings';
        $payload = ['schedule_id' => $schedule->id, 'quantity' => 1];
        $this->post($url, $payload)->assertRedirect('/login');
        $this->actingAs($product->owner)->post($url, $payload)->assertForbidden();
        $this->actingAs($user);
        $before = Booking::count();
        $this->post($url, $payload + ['x' => 1])->assertSessionHasNoErrors();
        $before++;
        $this->post($url, array_merge($payload, ['quantity' => $schedule->remaining_quota + 1]))->assertSessionHasErrors('quantity');
        $this->post($url, array_merge($payload, ['quantity' => 0]))->assertSessionHasErrors('quantity');
        $this->post($url, array_merge($payload, ['quantity' => 1.5]))->assertSessionHasErrors('quantity');
        $wrong = DestinationTicket::whereKeyNot($product->id)->firstOrFail()->schedules()->firstOrFail();
        $this->post($url, ['schedule_id' => $wrong->id, 'quantity' => 1])->assertNotFound();
        $schedule->update(['is_active' => false]);
        $this->post($url, $payload)->assertSessionHasErrors('schedule_id');
        $schedule->update(['is_active' => true, 'visit_date' => today()->subDay()]);
        $this->post($url, $payload)->assertSessionHasErrors('schedule_id');
        $schedule->update(['visit_date' => today(), 'close_time' => '00:01']);
        $this->post($url, $payload)->assertSessionHasErrors('schedule_id');
        $product->update(['is_active' => false]);
        $this->post($url, $payload)->assertSessionHasErrors('product');
        $this->assertEquals($before, Booking::count());
    }
}
