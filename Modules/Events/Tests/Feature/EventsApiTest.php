<?php

namespace Modules\Events\Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Events\Models\Event;
use Tests\TestCase;

class EventsApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_list_is_paginated_in_the_unified_shape(): void
    {
        Event::factory()->count(3)->create();

        $this->getJson('/api/v1/events')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('meta.total', 3)
            ->assertJsonStructure([
                'success', 'message',
                'data' => [['id', 'title', 'slug', 'type' => ['value', 'label'], 'status', 'starts_at', 'remaining_seats', 'category']],
                'meta' => ['current_page', 'last_page', 'per_page', 'total'],
            ]);
    }

    public function test_the_details_endpoint_uses_the_slug(): void
    {
        $event = Event::factory()->capacity(5, 2)->create();

        $this->getJson("/api/v1/events/{$event->slug}")
            ->assertOk()
            ->assertJsonPath('data.id', $event->id)
            ->assertJsonPath('data.remaining_seats', 3);
    }

    public function test_an_invalid_filter_returns_422_json(): void
    {
        $this->getJson('/api/v1/events?type=boat')
            ->assertUnprocessable()
            ->assertJsonValidationErrors('type');
    }
}
