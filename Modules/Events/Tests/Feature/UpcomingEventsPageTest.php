<?php

namespace Modules\Events\Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Events\Models\Category;
use Modules\Events\Models\Event;
use Modules\Events\Services\EventListingService;
use Tests\TestCase;

class UpcomingEventsPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_lists_published_events_and_hides_drafts(): void
    {
        Event::factory()->create(['title' => 'فعالية منشورة']);
        Event::factory()->draft()->create(['title' => 'فعالية مسودة']);

        $this->get(route('events.index'))
            ->assertOk()
            ->assertSee('فعالية منشورة')
            ->assertDontSee('فعالية مسودة');
    }

    public function test_it_filters_by_city(): void
    {
        Event::factory()->create(['title' => 'لقاء دمشق', 'city' => 'دمشق']);
        Event::factory()->create(['title' => 'لقاء حلب', 'city' => 'حلب']);

        $this->get(route('events.index', ['city' => 'حلب']))
            ->assertSee('لقاء حلب')
            ->assertDontSee('لقاء دمشق');
    }

    public function test_it_filters_by_type_and_category(): void
    {
        $workshop = Category::factory()->create(['slug' => 'workshop']);
        Event::factory()->online()->create(['title' => 'ورشة أونلاين', 'category_id' => $workshop->id]);
        Event::factory()->create(['title' => 'ورشة حضورية', 'category_id' => $workshop->id]);
        Event::factory()->online()->create(['title' => 'لقاء أونلاين']);

        $this->get(route('events.index', ['type' => 'online', 'category' => 'workshop']))
            ->assertSee('ورشة أونلاين')
            ->assertDontSee('ورشة حضورية')
            ->assertDontSee('لقاء أونلاين');
    }

    public function test_past_events_are_not_upcoming(): void
    {
        Event::factory()->past()->create(['title' => 'فعالية قديمة']);

        $this->get(route('events.index'))->assertDontSee('فعالية قديمة');
    }

    public function test_the_listing_is_paginated(): void
    {
        Event::factory()->count(EventListingService::PER_PAGE + 2)->create();

        $this->get(route('events.index', ['page' => 2]))
            ->assertOk()
            ->assertViewHas('events', fn ($events) => $events->count() === 2);
    }

    public function test_an_invalid_date_filter_is_rejected_with_an_arabic_message(): void
    {
        $this->get(route('events.index', ['date' => '11-12-2026']))
            ->assertSessionHasErrors(['date' => 'صيغة التاريخ يجب أن تكون سنة-شهر-يوم.']);
    }
}
