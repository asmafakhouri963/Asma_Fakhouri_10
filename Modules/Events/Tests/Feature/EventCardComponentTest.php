<?php

namespace Modules\Events\Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Events\Models\Event;
use Modules\Events\View\Components\Card;
use Tests\TestCase;

class EventCardComponentTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_card_computes_remaining_seats(): void
    {
        $event = Event::factory()->capacity(10, 5)->create(['title' => 'ورشة تصوير']);

        $this->component(Card::class, ['event' => $event])
            ->assertSee('ورشة تصوير')
            ->assertSee('باقي 5 مقاعد')
            ->assertDontSee('almost-full');
    }

    public function test_the_card_is_marked_almost_full_from_eighty_percent(): void
    {
        $event = Event::factory()->capacity(10, 8)->create();

        $this->component(Card::class, ['event' => $event])
            ->assertSee('almost-full')
            ->assertSee('باقي مقعدين');
    }

    public function test_a_full_event_shows_full(): void
    {
        $event = Event::factory()->capacity(3)->full()->create();

        $this->blade('<x-events::card :event="$event" />', ['event' => $event])
            ->assertSee('ممتلئة');
    }
}
