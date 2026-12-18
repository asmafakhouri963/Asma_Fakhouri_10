<?php

namespace Modules\Registrations\Events;

use Illuminate\Foundation\Events\Dispatchable;

/**
 * Fired by registrations:remind for each confirmed registration of an event
 * that starts within the next 24 hours.
 */
class RegistrationReminderDue
{
    use Dispatchable;

    public function __construct(
        public readonly int $registrationId,
        public readonly int $userId,
        public readonly string $eventTitle,
        public readonly string $startsAt,
        public readonly ?string $checkInCode,
    ) {}
}
