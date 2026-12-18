<?php

namespace Modules\Registrations\Tests\Fakes;

use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use Modules\Core\Contracts\EventCatalog;
use Modules\Core\DTO\EventSnapshot;

/**
 * In-memory EventCatalog: lets us test RegistrationService without the
 * Events module's implementation. This is the "swap the implementation"
 * benefit of binding a contract in the container.
 */
class FakeEventCatalog implements EventCatalog
{
    /** @var array<int, EventSnapshot> */
    public array $events = [];

    /** @var array<int, int> eventId => seats */
    public array $seatUpdates = [];

    public function add(int $id, int $capacity, int $seatsTaken = 0, bool $open = true, bool $membersOnly = false, ?CarbonImmutable $startsAt = null): EventSnapshot
    {
        $startsAt ??= CarbonImmutable::now()->addDays(2);

        return $this->events[$id] = new EventSnapshot(
            id: $id,
            communityId: 1,
            title: "Event {$id}",
            slug: "event-{$id}",
            startsAt: $startsAt,
            endsAt: $startsAt->addHours(2),
            capacity: $capacity,
            seatsTaken: $seatsTaken,
            membersOnly: $membersOnly,
            acceptsRegistrations: $open,
        );
    }

    public function find(int $eventId): ?EventSnapshot
    {
        return $this->events[$eventId] ?? null;
    }

    public function findMany(array $eventIds): array
    {
        return array_intersect_key($this->events, array_flip($eventIds));
    }

    public function lockForRegistration(int $eventId): EventSnapshot
    {
        return $this->events[$eventId];
    }

    public function updateSeatsTaken(int $eventId, int $seatsTaken): void
    {
        $this->seatUpdates[$eventId] = $seatsTaken;
        $e = $this->events[$eventId];
        $this->events[$eventId] = new EventSnapshot($e->id, $e->communityId, $e->title, $e->slug, $e->startsAt, $e->endsAt, $e->capacity, $seatsTaken, $e->membersOnly, $e->acceptsRegistrations);
    }

    public function startingBetween(CarbonInterface $from, CarbonInterface $to): array
    {
        return array_filter($this->events, fn (EventSnapshot $e) => $e->startsAt->between($from, $to));
    }
}
