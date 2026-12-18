<?php

namespace Modules\Registrations\Services;

use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Modules\Core\Contracts\EventCatalog;
use Modules\Core\DTO\EventSnapshot;
use Modules\Registrations\Enums\RegistrationStatus;
use Modules\Registrations\Models\Registration;
use Modules\Registrations\Support\CancellationWindow;

/**
 * Read side of the Registrations module (pages, API, RSVP panel).
 */
class RegistrationQueryService
{
    public function __construct(private EventCatalog $events) {}

    /**
     * The user's registrations. Each one gets its event snapshot attached as
     * the "eventSnapshot" relation, loaded with ONE query through the
     * EventCatalog contract (no N+1, no dependency on the Event model).
     */
    public function forUser(User $user, int $perPage = 15): LengthAwarePaginator
    {
        $registrations = Registration::query()
            ->where('user_id', $user->id)
            ->latest()
            ->paginate($perPage);

        $events = $this->events->findMany($registrations->pluck('event_id')->all());

        $registrations->getCollection()->each(
            fn (Registration $registration) => $registration->setRelation('eventSnapshot', $events[$registration->event_id] ?? null)
        );

        return $registrations;
    }

    /**
     * Data for the RSVP panel on the event page.
     *
     * @return array{event: ?EventSnapshot, registration: ?Registration, waitlistRank: ?int, waitlistCount: int, canCancel: bool, cancelDeadline: mixed}
     */
    public function panel(?User $user, int $eventId): array
    {
        $event = $this->events->find($eventId);
        $registration = $user
            ? Registration::query()->forEvent($eventId)->where('user_id', $user->id)->first()
            : null;

        $waitlistRank = null;
        if ($registration?->status === RegistrationStatus::Waitlisted) {
            $waitlistRank = Registration::query()->forEvent($eventId)
                ->status(RegistrationStatus::Waitlisted)
                ->where('waitlist_position', '<=', $registration->waitlist_position)
                ->count();
        }

        return [
            'event' => $event,
            'registration' => $registration,
            'waitlistRank' => $waitlistRank,
            'waitlistCount' => Registration::query()->forEvent($eventId)->status(RegistrationStatus::Waitlisted)->count(),
            'canCancel' => $event !== null
                && $registration?->status?->isActive()
                && CancellationWindow::allows($event->startsAt, now()),
            'cancelDeadline' => $event ? CancellationWindow::deadline($event->startsAt) : null,
        ];
    }

    public function registrants(int $eventId, int $perPage = 50): LengthAwarePaginator
    {
        return Registration::query()
            ->forEvent($eventId)
            ->with('user:id,name,email')
            ->orderByRaw("case status when 'confirmed' then 1 when 'attended' then 2 when 'waitlisted' then 3 when 'absent' then 4 else 5 end")
            ->orderBy('waitlist_position')
            ->orderBy('id')
            ->paginate($perPage);
    }
}
