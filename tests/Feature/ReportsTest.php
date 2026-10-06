<?php

namespace Tests\Feature;

use App\Models\DestinationTicket;
use App\Models\TourPackage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Bookings\Services\BookingService;
use Modules\Payments\Services\PaymentService;
use Tests\TestCase;

class ReportsTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_scoped_reports_revenue_best_sellers_and_filters(): void
    {
        $this->withoutVite();
        $owner = User::where('role', 'pengelola')->firstOrFail();
        $user = User::where('role', 'wisatawan')->firstOrFail();
        $destination = DestinationTicket::firstOrFail();
        $tour = TourPackage::firstOrFail();
        $booking = app(BookingService::class)->create($user, $destination, $destination->schedules()->available()->firstOrFail()->id, 3);
        app(PaymentService::class)->confirm($user, $booking, 'QRIS');
        $booking->forceFill(['created_at' => '2026-09-01 12:00:00'])->save();
        $pending = app(BookingService::class)->create($user, $tour, $tour->schedules()->available()->firstOrFail()->id, 2);
        $pending->forceFill(['created_at' => '2026-09-02 12:00:00'])->save();
        $other = User::create(['name' => 'Unrelated owner', 'email' => 'report-owner@example.com', 'password' => 'password', 'role' => 'pengelola']);
        $foreign = DestinationTicket::create(['owner_id' => $other->id, 'name' => 'Private foreign product', 'description' => 'Other data', 'location' => 'Other', 'price' => 9000000, 'is_active' => true]);
        $schedule = $foreign->schedules()->create(['visit_date' => today()->addDay(), 'open_time' => '08:00', 'close_time' => '17:00', 'quota' => 100, 'remaining_quota' => 100, 'is_active' => true]);
        $foreignBooking = app(BookingService::class)->create($user, $foreign, $schedule->id, 1);
        app(PaymentService::class)->confirm($user, $foreignBooking, 'QRIS');
        $this->actingAs($owner)->get('/pengelola/reports')->assertOk()->assertDontSee('Private foreign product')->assertDontSee($foreignBooking->booking_code)
            ->assertViewHas('totals', fn ($totals) => $totals['bookings'] === 2 && $totals['destinations'] === 1 && $totals['tours'] === 1 && $totals['revenue'] == $destination->price * 3)
            ->assertViewHas('best', fn ($best) => $best->count() === 1 && $best->first()->participants == 3);
        $this->get('/pengelola/transactions')->assertOk()->assertDontSee($foreignBooking->booking_code)->assertViewHas('count', 2);
        $this->get('/pengelola/reports?start_date=2026-09-01&end_date=2026-09-01&type=destination&status=PAID')->assertOk()->assertViewHas('totals', fn ($totals) => $totals['bookings'] === 1 && $totals['tours'] === 0);
        $this->get('/pengelola/transactions?type=tour&status=PENDING')->assertOk()->assertViewHas('count', 1)->assertViewHas('revenue', 0);
        $this->get('/pengelola/reports?start_date=2026-09-03&end_date=2026-09-01')->assertSessionHasErrors('end_date');
        $this->get('/pengelola/reports?type=bad&status=bad')->assertSessionHasErrors(['type', 'status']);
        $this->get('/pengelola/reports?start_date=invalid')->assertSessionHasErrors('start_date');
        $this->get('/pengelola/dashboard')->assertOk()->assertViewHas('bookingCount', 2)->assertViewHas('revenue', $destination->price * 3);
        $this->actingAs($other)->get('/pengelola/reports')->assertOk()->assertDontSee($booking->booking_code)->assertViewHas('totals', fn ($totals) => $totals['bookings'] === 1);
    }

    public function test_guests_and_travelers_cannot_view_owner_financial_pages(): void
    {
        foreach (['/pengelola/transactions', '/pengelola/reports'] as $url) {
            $this->get($url)->assertRedirect('/login');
        }
        $this->actingAs(User::where('role', 'wisatawan')->firstOrFail());
        foreach (['/pengelola/transactions', '/pengelola/reports'] as $url) {
            $this->get($url)->assertForbidden();
        }
    }
}
