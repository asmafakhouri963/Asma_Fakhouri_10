<?php

namespace Modules\Registrations\Events;

use Illuminate\Contracts\Events\ShouldDispatchAfterCommit;
use Illuminate\Foundation\Events\Dispatchable;

/**
 * Plain data only: listeners (Notifications module) never need
 * the Registration or Event models. Dispatched after the DB commit.
 */
class RegistrationConfirmed implements ShouldDispatchAfterCommit
{
    use Dispatchable;

    public function __construct(
        public readonly int $registrationId,
        public readonly int $userId,
        public readonly int $eventId,
        public readonly string $eventTitle,
        public readonly string $startsAt,
        public readonly string $checkInCode,
    ) {}
}
