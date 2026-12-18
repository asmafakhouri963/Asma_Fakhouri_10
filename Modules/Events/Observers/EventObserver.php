<?php

namespace Modules\Events\Observers;

use Illuminate\Support\Str;
use Modules\Events\Models\Event;
use Modules\Events\Services\EventListingService;

/**
 * Automatic, technical side effects of saving an event
 * (no business decisions here — those fire domain events from EventService):
 *  - generate a unique slug on create,
 *  - clear the cached listings whenever an event changes.
 */
class EventObserver
{
    public function creating(Event $event): void
    {
        if (blank($event->slug)) {
            $event->slug = $this->uniqueSlug($event->title);
        }
    }

    public function saved(Event $event): void
    {
        EventListingService::flush();
    }

    public function deleted(Event $event): void
    {
        EventListingService::flush();
    }

    private function uniqueSlug(string $title): string
    {
        $base = Str::limit(Str::slug($title), 120, '') ?: 'event';

        do {
            $slug = $base.'-'.Str::lower(Str::random(6));
        } while (Event::withDrafts()->withTrashed()->where('slug', $slug)->exists());

        return $slug;
    }
}
