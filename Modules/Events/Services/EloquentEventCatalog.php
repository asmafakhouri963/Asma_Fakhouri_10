<?php

namespace Modules\Events\Services;

use Carbon\CarbonInterface;
use Modules\Core\Contracts\EventCatalog;
use Modules\Core\DTO\EventSnapshot;
use Modules\Events\Enums\EventStatus;
use Modules\Events\Models\Event;

/**
 * The Events module's implementation of the EventCatalog contract.
 * Bound in EventsServiceProvider::register().
 */
class EloquentEventCatalog implements EventCatalog
{
    public function find(int $eventId): ?EventSnapshot
    {
        return Event::withDrafts()->find($eventId)?->toSnapshot();
    }

    public function findMany(array $eventIds): array
    {
        if ($eventIds === []) {
            return [];
        }

        return Event::withDrafts()
            ->whereIn('id', array_unique($eventIds))
            ->get()
            ->mapWithKeys(fn (Event $event) => [$event->id => $event->toSnapshot()])
            ->all();
    }

    public function lockForRegistration(int $eventId): EventSnapshot
    {
        return Event::withDrafts()->lockForUpdate()->findOrFail($eventId)->toSnapshot();
    }

    public function updateSeatsTaken(int $eventId, int $seatsTaken): void
    {
        $event = Event::withDrafts()->findOrFail($eventId);
        $event->seats_taken = max(0, $seatsTaken);

        if ($event->status->isOpen()) {
            $event->status = $event->remainingSeats() === 0 ? EventStatus::Full : EventStatus::Published;
        }

        $event->save(); // EventObserver clears the cached listings
    }

    public function startingBetween(CarbonInterface $from, CarbonInterface $to): array
    {
        return Event::query()
            ->whereIn('status', EventStatus::open())
            ->whereBetween('starts_at', [$from, $to])
            ->get()
            ->mapWithKeys(fn (Event $event) => [$event->id => $event->toSnapshot()])
            ->all();
    }
}
