<?php

namespace Tests\Feature;

use App\Models\PageView;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class CheckoutPageViewSyncTest extends TestCase
{
    use RefreshDatabase;

    public function test_checkout_page_views_are_copied_to_the_shop(): void
    {
        config(['services.catalogue.url' => 'https://evorapharma.test']);
        Http::fake(['https://evorapharma.test/*' => Http::response(['ok' => true])]);

        $view = PageView::query()->create([
            'session_id' => 'session-1',
            'visitor_id' => '6ba7b810-9dad-11d1-80b4-00c04fd430c8',
            'visitor_hash' => str_repeat('a', 64),
            'path' => '/checkout',
            'full_url' => 'https://checkout.evorapharma.co.uk/checkout',
            'device' => 'desktop',
            'browser' => 'Chrome',
            'viewed_at' => now(),
        ]);

        $this->artisan('page-views:push-to-catalogue')->assertSuccessful();

        Http::assertSent(function ($request) use ($view) {
            return $request->url() === 'https://evorapharma.test/api/page-views'
                && $request['external_key'] === 'checkout-'.$view->id
                && $request['path'] === 'checkout.evorapharma.co.uk/checkout'
                && $request['visitor_id'] === '6ba7b810-9dad-11d1-80b4-00c04fd430c8';
        });
        $this->assertNotNull($view->fresh()->synced_to_catalogue_at);

        $this->artisan('page-views:push-to-catalogue')->assertSuccessful();
        Http::assertSentCount(1);
    }
}
