<?php

namespace Tests\Feature;

use App\Models\DestinationTicket;
use App\Models\TourPackage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_catalogs_details_search_and_local_fallback(): void
    {
        $this->withoutVite();
        foreach (['/', '/destinations', '/tours'] as $url) {
            $this->get($url)->assertOk();
        }
        foreach ([DestinationTicket::class => 'destinations', TourPackage::class => 'tours'] as $model => $kind) {
            $product = $model::firstOrFail();
            $this->get('/'.$kind.'/'.$product->id)->assertOk()->assertSee($product->name)->assertSee('Masuk untuk memesan');
            $this->assertStringContainsString('/images/placeholders/', $product->image_url);
            $product->update(['image_path' => 'missing.jpg']);
            $this->assertStringContainsString('/images/placeholders/', $product->fresh()->image_url);
            $product->update(['is_active' => false]);
            $this->get('/'.$kind.'/'.$product->id)->assertNotFound();
        }
        $this->get('/destinations?q=not-a-real-place')->assertOk()->assertSee('Belum ada perjalanan yang cocok');
    }
}
