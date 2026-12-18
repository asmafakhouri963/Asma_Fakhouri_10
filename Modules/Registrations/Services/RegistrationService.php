<?php

namespace Modules\Registrations\Services;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Modules\Core\Contracts\CommunityDirectory;
use Modules\Core\Contracts\EventCatalog;
use Modules\Core\DTO\EventSnapshot;
use Modules\Registrations\Enums\RegistrationStatus;
use Modules\Registrations\Events\EventRegistrationsCancelled;
use Modules\Registrations\Events\RegistrationConfirmed;
use Modules\Registrations\Events\WaitlistPromoted;
use Modules\Registrations\Exceptions\RegistrationException;
use Modules\Registrations\Models\Registration;
use Modules\Registrations\Support\CancellationWindow;

/**
 * All registration business rules. Used by the web and API controllers.
 *
 * It talks to other modules ONLY through contracts:
 *  - EventCatalog        (Events module)       lock the event, update seats
 *  - CommunityDirectory  (Communities module)  members-only check
 */
class RegistrationService
{
    public function __construct(
        private EventCatalog $events,
        private CommunityDirectory $communities,
    ) {}

    public function register(User $user, int $eventId): Registration
    {
        return DB::transaction(function () use ($user, $eventId) {
            // 1) Lock the event row: two users cannot take the last seat together.
            $event = $this->events->lockForRegistration($eventId);

            if (! $event->acceptsRegistrations) {
                throw RegistrationException::closed();
            }

            if ($event->membersOnly && ! $this->communities->isMember($user->id, $event->communityId)) {
                throw RegistrationException::membersOnly();
            }

            // 2) One row per user and event: reuse it after a cancellation.
            $registration = Registration::query()
                ->forEvent($eventId)
                ->where('user_id', $user->id)
                ->lockForUpdate()
                ->first() ?? new Registration;

            if ($registration->exists && $registration->status->isActive()) {
                throw RegistrationException::alreadyRegistered();
            }

            $registration->event_id = $eventId;
            $registration->user_id = $user->id;
            $registration->cancelled_at = null;
            $registration->checked_in_at = null;
            $registration->reminded_at = null;

            // 3) Seat available → confirmed, otherwise → end of the waitlist.
            if ($event->hasFreeSeat()) {
                $this->confirm($registration);
                $registration->save();
                $this->syncSeats($eventId);

                $this->dispatchConfirmed($registration, $event, promoted: false);
            } else {
                $registration->status = RegistrationStatus::Waitlisted;
                $registration->check_in_code = null;
                $registration->waitlist_position = $this->nextWaitlistPosition($eventId);
                $registration->save();
            }

            return $registration;
        });
    }

    public function cancel(Registration $registration): Registration
    {
        return DB::transaction(function () use ($registration) {
            // Same lock order as register(): event first, then registration.
            $event = $this->events->lockForRegistration($registration->event_id);
            $registration = Registration::query()->lockForUpdate()->findOrFail($registration->id);

            if (! $registration->status->isActive()) {
                throw RegistrationException::notActive();
            }

            if (! CancellationWindow::allows($event->startsAt, now())) {
                throw RegistrationException::tooLateToCancel();
            }

            $wasConfirmed = $registration->status === RegistrationStatus::Confirmed;

            $registration->status = RegistrationStatus::Cancelled;
            $registration->cancelled_at = now();
            $registration->waitlist_position = null;
            $registration->check_in_code = null;
            $registration->save();

            if ($wasConfirmed) {
                $this->promoteNext($event);
                $this->syncSeats($event->id);
            }

            return $registration;
        });
    }

    public function checkIn(int $eventId, string $code): Registration
    {
        return DB::transaction(function () use ($eventId, $code) {
            $registration = Registration::query()
                ->forEvent($eventId)
                ->where('check_in_code', Str::upper(trim($code)))
                ->lockForUpdate()
                ->first();

            if (! $registration || $registration->status !== RegistrationStatus::Confirmed) {
                throw RegistrationException::invalidCode();
            }

            $registration->status = RegistrationStatus::Attended;
            $registration->checked_in_at = now();
            $registration->save();

            return $registration;
        });
    }

    /**
     * Called when an event ends: confirmed registrations that were never
     * checked in become "absent". Saved one by one so the observer audits each.
     */
    public function markAbsentees(int $eventId): int
    {
        $count = 0;

        Registration::query()
            ->forEvent($eventId)
            ->status(RegistrationStatus::Confirmed)
            ->eachById(function (Registration $registration) use (&$count) {
                $registration->status = RegistrationStatus::Absent;
                $registration->save();
                $count++;
            });

        return $count;
    }

    /**
     * Called when an organizer cancels an event.
     */
    public function cancelAllForEvent(int $eventId, string $eventTitle, string $startsAt): int
    {
        return DB::transaction(function () use ($eventId, $eventTitle, $startsAt) {
            $userIds = [];

            Registration::query()
                ->forEvent($eventId)
                ->whereIn('status', [RegistrationStatus::Confirmed->value, RegistrationStatus::Waitlisted->value])
                ->lockForUpdate()
                ->eachById(function (Registration $registration) use (&$userIds) {
                    $registration->status = RegistrationStatus::Cancelled;
                    $registration->cancelled_at = now();
                    $registration->waitlist_position = null;
                    $registration->check_in_code = null;
                    $registration->save();
                    $userIds[] = $registration->user_id;
                });

            $this->syncSeats($eventId);

            if ($userIds !== []) {
                EventRegistrationsCancelled::dispatch($eventId, $eventTitle, $startsAt, $userIds);
            }

            return count($userIds);
        });
    }

    private function promoteNext(EventSnapshot $event): ?Registration
    {
        $next = Registration::query()
            ->forEvent($event->id)
            ->waitlistOrder()
            ->lockForUpdate()
            ->first();

        if (! $next) {
            return null;
        }

        $this->confirm($next);
        $next->save();

        $this->dispatchConfirmed($next, $event, promoted: true);

        return $next;
    }

    private function confirm(Registration $registration): void
    {
        $registration->status = RegistrationStatus::Confirmed;
        $registration->waitlist_position = null;
        $registration->check_in_code = $this->newCheckInCode();
    }

    /** The registrations table is the source of truth for taken seats. */
    private function syncSeats(int $eventId): void
    {
        $taken = Registration::query()
            ->forEvent($eventId)
            ->whereIn('status', RegistrationStatus::seated())
            ->count();

        $this->events->updateSeatsTaken($eventId, $taken);
    }

    private function nextWaitlistPosition(int $eventId): int
    {
        return (int) Registration::query()->forEvent($eventId)->max('waitlist_position') + 1;
    }

    private function newCheckInCode(): string
    {
        do {
            $code = Str::upper(Str::random(8));
        } while (Registration::query()->where('check_in_code', $code)->exists());

        return $code;
    }

    private function dispatchConfirmed(Registration $registration, EventSnapshot $event, bool $promoted): void
    {
        $args = [
            $registration->id,
            $registration->user_id,
            $event->id,
            $event->title,
            $event->startsAt->toIso8601String(),
            (string) $registration->check_in_code,
        ];

        $promoted ? WaitlistPromoted::dispatch(...$args) : RegistrationConfirmed::dispatch(...$args);
    }
}
