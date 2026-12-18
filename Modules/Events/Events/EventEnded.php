<?php

namespace Modules\Events\Events;

use Illuminate\Contracts\Events\ShouldDispatchAfterCommit;
use Illuminate\Foundation\Events\Dispatchable;

/**
 * Fired by events:finalize when an event's end time has passed.
 */
class EventEnded implements ShouldDispatchAfterCommit
{
    use Dispatchable;

    public function __construct(public readonly int $eventId) {}
}
