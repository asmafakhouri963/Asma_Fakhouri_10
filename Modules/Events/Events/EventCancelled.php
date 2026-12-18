<?php

namespace Modules\Events\Events;

use Illuminate\Contracts\Events\ShouldDispatchAfterCommit;
use Illuminate\Foundation\Events\Dispatchable;

/**
 * Fired when an organizer cancels an event.
 * Carries plain data only, so listeners never need the Event model.
 */
class EventCancelled implements ShouldDispatchAfterCommit
{
    use Dispatchable;

    public function __construct(
        public readonly int $eventId,
        public readonly string $title,
        public readonly string $startsAt,
    ) {}
}
