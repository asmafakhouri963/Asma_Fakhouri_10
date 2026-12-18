<?php

namespace Modules\Registrations\Listeners;

use Modules\Events\Events\EventCancelled;
use Modules\Registrations\Services\RegistrationService;

/**
 * Synchronous: the registrations must be cancelled right away.
 */
class CancelRegistrationsOfCancelledEvent
{
    public function __construct(private RegistrationService $registrations) {}

    public function handle(EventCancelled $event): void
    {
        $this->registrations->cancelAllForEvent($event->eventId, $event->title, $event->startsAt);
    }
}
