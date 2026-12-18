<?php

namespace Modules\Events\Console;

use Illuminate\Console\Command;
use Modules\Events\Enums\EventStatus;
use Modules\Events\Events\EventEnded;
use Modules\Events\Models\Event;

/**
 * Marks finished events as "ended" and fires EventEnded for each one.
 * The Registrations module listens to EventEnded and records absences.
 *
 * Scheduled every 15 minutes with withoutOverlapping().
 */
class FinalizeEventsCommand extends Command
{
    protected $signature = 'events:finalize';

    protected $description = 'Mark events whose end time has passed as ended and record absences';

    public function handle(): int
    {
        $count = 0;

        Event::query()
            ->whereIn('status', EventStatus::open())
            ->where('ends_at', '<', now())
            ->chunkById(100, function ($events) use (&$count) {
                foreach ($events as $event) {
                    $event->status = EventStatus::Ended;
                    $event->save();

                    EventEnded::dispatch($event->id);
                    $count++;
                }
            });

        $this->info("Finalized {$count} event(s).");

        return self::SUCCESS;
    }
}
