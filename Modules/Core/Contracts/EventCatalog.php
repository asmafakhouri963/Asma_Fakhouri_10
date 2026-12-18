<?php

namespace Modules\Core\Contracts;

use Carbon\CarbonInterface;
use Modules\Core\DTO\EventSnapshot;

/**
 * Access to events for other modules (mainly Registrations).
 *
 * Implemented by:  Modules\Events\Services\EloquentEventCatalog
 * Bound in:        Modules\Events\Providers\EventsServiceProvider::register()
 *
 * Returns EventSnapshot DTOs, never the Eloquent Event model, so no other
 * module can reach into the Events module's internals.
 */
interface EventCatalog
{
    public function find(int $eventId): ?EventSnapshot;

    /**
     * @param  array<int, int>  $eventIds
     * @return array<int, EventSnapshot> keyed by event id
     */
    public function findMany(array $eventIds): array;

    /**
     * Locks the event row (SELECT ... FOR UPDATE) and returns its snapshot.
     * Must be called inside DB::transaction().
     *
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException
     */
    public function lockForRegistration(int $eventId): EventSnapshot;

    /**
     * Stores the number of confirmed seats and switches the status
     * between "published" and "full" accordingly.
     */
    public function updateSeatsTaken(int $eventId, int $seatsTaken): void;

    /**
     * Published or full events starting in the given window.
     *
     * @return array<int, EventSnapshot> keyed by event id
     */
    public function startingBetween(CarbonInterface $from, CarbonInterface $to): array;
}
