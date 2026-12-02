<?php

namespace Tests\Feature;

use App\Models\DestinationTicket;
use App\Models\TourPackage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_and_schedule_lifecycle_for_both_types(): void
    {
        $this->withoutVite();
        $owner = User::where('role', 'pengelola')->firstOrFail();
        $this->actingAs($owner);
        $this->get('/pengelola/dashboard')->assertOk();
        foreach ([DestinationTicket::class => 'destinations', TourPackage::class => 'tours'] as $model => $kind) {
            $base = '/pengelola/'.$kind;
            $this->get($base)->assertOk();
            $this->get($base.'/create')->assertOk();
            $data = ['name' => 'Test '.$kind, 'description' => 'Test description', 'category' => 'Pantai', 'features' => 'pasir putih berenang', 'price' => 10000, 'location' => 'Pandeglang', 'duration' => '1 hari', 'guide_name' => 'Guide', 'itinerary' => 'Visit the coast', 'is_active' => 1, 'owner_id' => 9999];
            $this->post($base, $data)->assertSessionHasNoErrors()->assertRedirect($base);
            $product = $model::where('name', $data['name'])->firstOrFail();
            $this->assertEquals($owner->id, $product->owner_id);
            $this->get($base.'/'.$product->id.'/edit')->assertOk();
            $data['price'] = 20000;
            $this->put($base.'/'.$product->id, $data)->assertSessionHasNoErrors();
            $this->assertEquals('20000.00', $product->fresh()->price);
            $scheduleData = ['visit_date' => today()->addDays(30)->toDateString(), 'open_time' => '08:00', 'close_time' => '17:00', 'start_date' => today()->addDays(30)->toDateString(), 'end_date' => today()->addDays(31)->toDateString(), 'departure_time' => '07:00', 'quota' => 10, 'is_active' => 1, 'remaining_quota' => 999];
            $scheduleBase = $base.'/'.$product->id.'/schedules';
            $this->get($scheduleBase.'/create')->assertOk();
            $this->post($scheduleBase, $scheduleData)->assertSessionHasNoErrors()->assertRedirect($scheduleBase);
            $schedule = $product->schedules()->firstOrFail();
            $this->assertEquals(10, $schedule->remaining_quota);
            $this->get($scheduleBase)->assertOk();
            $this->get($scheduleBase.'/'.$schedule->id.'/edit')->assertOk();
            $schedule->update(['remaining_quota' => 6]);
            $scheduleData['quota'] = 15;
            $this->put($scheduleBase.'/'.$schedule->id, $scheduleData)->assertSessionHasNoErrors();
            $this->assertEquals(11, $schedule->fresh()->remaining_quota);
            $scheduleData['quota'] = 3;
            $this->put($scheduleBase.'/'.$schedule->id, $scheduleData)->assertSessionHasErrors('quota');
            $this->assertEquals(11, $schedule->fresh()->remaining_quota);
            $this->delete($scheduleBase.'/'.$schedule->id)->assertSessionHasNoErrors();
            $this->assertNull($schedule->fresh());
            $this->delete($base.'/'.$product->id)->assertSessionHasNoErrors();
            $this->assertNull($product->fresh());
            $this->post($base, array_merge($data, ['price' => 0]))->assertSessionHasErrors('price');
        }
    }

    public function test_owner_and_role_boundaries(): void
    {
        $this->withoutVite();
        $other = User::create(['name' => 'Other Owner', 'email' => 'other-owner@example.com', 'password' => 'password', 'role' => 'pengelola']);
        foreach ([DestinationTicket::class => 'destinations', TourPackage::class => 'tours'] as $model => $kind) {
            $product = $model::firstOrFail();
            $schedule = $product->schedules()->firstOrFail();
            $base = '/pengelola/'.$kind.'/'.$product->id;
            $this->actingAs($other)->get('/pengelola/'.$kind)->assertOk()->assertDontSee($product->name);
            $this->get($base.'/edit')->assertNotFound();
            $this->put($base, [])->assertNotFound();
            $this->delete($base)->assertNotFound();
            $this->get($base.'/schedules')->assertNotFound();
            $this->put($base.'/schedules/'.$schedule->id, [])->assertNotFound();
            $this->delete($base.'/schedules/'.$schedule->id)->assertNotFound();
            $this->actingAs($product->owner);
            $wrong = $model::whereKeyNot($product->id)->firstOrFail()->schedules()->firstOrFail();
            $this->get($base.'/schedules/'.$wrong->id.'/edit')->assertNotFound();
        }
        $traveler = User::where('role', 'wisatawan')->firstOrFail();
        $this->actingAs($traveler);
        foreach (['/pengelola/dashboard', '/pengelola/destinations', '/pengelola/tours'] as $url) {
            $this->get($url)->assertForbidden();
        }
    }
}
