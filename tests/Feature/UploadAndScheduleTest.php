<?php

namespace Tests\Feature;

use App\Models\DestinationTicket;
use App\Models\TourPackage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Modules\Bookings\Services\BookingService;
use Tests\TestCase;

class UploadAndScheduleTest extends TestCase
{
    use RefreshDatabase;

    public function test_upload_validation_local_image_url_and_missing_fallback(): void
    {
        Storage::fake('public');
        $owner = User::where('role', 'pengelola')->firstOrFail();
        $this->actingAs($owner);
        $data = ['name' => 'Uploaded destination', 'description' => 'Local image', 'category' => 'Pantai', 'features' => 'berenang pasir', 'price' => 10000, 'location' => 'Carita', 'is_active' => 1];
        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+jQ4kAAAAASUVORK5CYII=');
        $this->post('/pengelola/destinations', $data + ['image' => UploadedFile::fake()->createWithContent('beach.png', $png)])->assertSessionHasNoErrors();
        $product = DestinationTicket::where('name', $data['name'])->firstOrFail();
        Storage::disk('public')->assertExists($product->image_path);
        $this->assertStringContainsString('/storage/products/', $product->image_url);
        Storage::disk('public')->delete($product->image_path);
        $this->assertStringContainsString('/images/placeholders/', $product->fresh()->image_url);
        $this->post('/pengelola/destinations', $data + ['image' => UploadedFile::fake()->createWithContent('bad.svg', '<svg></svg>')])->assertSessionHasErrors('image');
    }

    public function test_schedule_dates_times_and_booked_dates_are_validated(): void
    {
        $owner = User::where('role', 'pengelola')->firstOrFail();
        $this->actingAs($owner);
        $destination = DestinationTicket::firstOrFail();
        $base = '/pengelola/destinations/'.$destination->id.'/schedules';
        $data = ['visit_date' => today()->subDay()->toDateString(), 'open_time' => '17:00', 'close_time' => '08:00', 'quota' => 0, 'is_active' => 1];
        $this->post($base, $data)->assertSessionHasErrors(['visit_date', 'close_time', 'quota']);
        $tour = TourPackage::firstOrFail();
        $this->post('/pengelola/tours/'.$tour->id.'/schedules', ['start_date' => today()->addDay()->toDateString(), 'end_date' => today()->toDateString(), 'departure_time' => 'bad', 'quota' => 10, 'is_active' => 1])->assertSessionHasErrors(['end_date', 'departure_time']);
        $schedule = $destination->schedules()->available()->firstOrFail();
        app(BookingService::class)->create(User::where('role', 'wisatawan')->firstOrFail(), $destination, $schedule->id, 1);
        $data = ['visit_date' => $schedule->visit_date->addDay()->toDateString(), 'open_time' => substr($schedule->open_time, 0, 5), 'close_time' => substr($schedule->close_time, 0, 5), 'quota' => $schedule->quota, 'is_active' => 1];
        $this->put($base.'/'.$schedule->id, $data)->assertSessionHasErrors('visit_date');
        $this->assertEquals(100, $schedule->fresh()->remaining_quota);
    }
}
