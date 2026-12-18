<?php

namespace Modules\Registrations\Events;

use Illuminate\Contracts\Events\ShouldDispatchAfterCommit;
use Illuminate\Foundation\Events\Dispatchable;

/**
 * Fired after an organizer cancelled an event and all its active
 * registrations were cancelled. Carries the affected user ids.
 */
class EventRegistrationsCancelled implements ShouldDispatchAfterCommit
{
    use Dispatchable;

    /**
     * @param  array<int, int>  $userIds
     */
    public function __construct(
        public readonly int $eventId,
        public readonly string $eventTitle,
        public readonly string $startsAt,
        public readonly array $userIds,
    ) {}
}
