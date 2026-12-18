<?php

namespace Modules\Events\Tests\Unit;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Core\Contracts\EventCatalog;
use Modules\Events\Enums\EventStatus;
use Modules\Events\Models\Event;
use Modules\Events\Services\EloquentEventCatalog;
use Tests\TestCase;

class EventCatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_contract_is_bound_to_the_eloquent_implementation(): void
    {
        $this->assertInstanceOf(EloquentEventCatalog::class, $this->app->make(EventCatalog::class));
    }

    public function test_updating_seats_to_capacity_marks_the_event_full(): void
    {
        $event = Event::factory()->capacity(2)->create();

        $this->app->make(EventCatalog::class)->updateSeatsTaken($event->id, 2);

        $this->assertSame(EventStatus::Full, $event->fresh()->status);
    }

    public function test_freeing_a_seat_reopens_a_full_event(): void
    {
        $event = Event::factory()->capacity(2)->full()->create();

        $this->app->make(EventCatalog::class)->updateSeatsTaken($event->id, 1);

        $this->assertSame(EventStatus::Published, $event->fresh()->status);
    }

    public function test_the_snapshot_reports_remaining_seats(): void
    {
        $event = Event::factory()->capacity(10, 7)->create();

        $snapshot = $this->app->make(EventCatalog::class)->find($event->id);

        $this->assertSame(3, $snapshot->remainingSeats());
        $this->assertTrue($snapshot->acceptsRegistrations);
    }
}
