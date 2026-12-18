<?php

namespace Modules\Registrations\Console;

use Illuminate\Console\Command;
use Modules\Core\Contracts\EventCatalog;
use Modules\Registrations\Enums\RegistrationStatus;
use Modules\Registrations\Events\RegistrationReminderDue;
use Modules\Registrations\Models\Registration;

/**
 * Fires RegistrationReminderDue for confirmed registrations of events that
 * start within the next 24 hours. Each registration is reminded once
 * (reminded_at). The Notifications module sends the actual message; if it
 * is disabled, nobody listens and nothing breaks.
 *
 * Scheduled hourly with withoutOverlapping().
 */
class SendRemindersCommand extends Command
{
    protected $signature = 'registrations:remind {--hours=24 : Remind for events starting within this many hours}';

    protected $description = 'Remind confirmed registrants of events starting within 24 hours';

    public function handle(EventCatalog $catalog): int
    {
        $events = $catalog->startingBetween(now(), now()->addHours((int) $this->option('hours')));
        $count = 0;

        if ($events !== []) {
            Registration::query()
                ->whereIn('event_id', array_keys($events))
                ->status(RegistrationStatus::Confirmed)
                ->whereNull('reminded_at')
                ->eachById(function (Registration $registration) use ($events, &$count) {
                    $event = $events[$registration->event_id];

                    RegistrationReminderDue::dispatch(
                        $registration->id,
                        $registration->user_id,
                        $event->title,
                        $event->startsAt->toIso8601String(),
                        $registration->check_in_code,
                    );

                    $registration->reminded_at = now();
                    $registration->save();
                    $count++;
                });
        }

        $this->info("Sent {$count} reminder(s).");

        return self::SUCCESS;
    }
}
