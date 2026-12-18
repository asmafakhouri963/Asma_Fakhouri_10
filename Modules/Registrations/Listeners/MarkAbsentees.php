<?php

namespace Modules\Registrations\Listeners;

use Modules\Events\Events\EventEnded;
use Modules\Registrations\Services\RegistrationService;

class MarkAbsentees
{
    public function __construct(private RegistrationService $registrations) {}

    public function handle(EventEnded $event): void
    {
        $this->registrations->markAbsentees($event->eventId);
    }
}
