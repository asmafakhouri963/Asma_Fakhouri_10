<?php

namespace Modules\Events\Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Modules\Events\Models\Event;
use Modules\Events\Services\EventListingService;
use Tests\TestCase;

class EventCacheTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_listing_is_served_from_cache(): void
    {
        Event::factory()->count(3)->create();
        $service = $this->app->make(EventListingService::class);
        $service->upcoming([]);

        DB::enableQueryLog();
        $service->upcoming([]);

        $this->assertCount(0, DB::getQueryLog());
    }

    public function test_updating_an_event_clears_the_cached_listing(): void
    {
        $event = Event::factory()->create(['title' => 'العنوان القديم']);
        $service = $this->app->make(EventListingService::class);
        $service->upcoming([]);

        $event->update(['title' => 'العنوان الجديد']); // EventObserver flushes the "events" tag

        $titles = $service->upcoming([])['events']->pluck('title');
        $this->assertTrue($titles->contains('العنوان الجديد'));
    }
}
