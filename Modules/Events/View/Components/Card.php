<?php

namespace Modules\Events\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;
use Modules\Core\DTO\CommunitySummary;
use Modules\Events\Models\Event;

/**
 * <x-events::card :event="$event" :community="$communities[$event->community_id] ?? null" />
 *
 * Class-based because it has logic: remaining seats, "almost full" state
 * and the cover URL. The view only prints the results.
 * Replaces the event card that was copy-pasted in 14 places.
 */
class Card extends Component
{
    public const ALMOST_FULL_RATIO = 0.8;

    public int $remaining;

    public bool $isFull;

    public bool $almostFull;

    public ?string $coverUrl;

    public function __construct(
        public Event $event,
        public ?CommunitySummary $community = null,
    ) {
        $this->remaining = $event->remainingSeats();
        $this->isFull = $this->remaining === 0;
        $this->almostFull = ! $this->isFull
            && $event->capacity > 0
            && ($event->seats_taken / $event->capacity) >= self::ALMOST_FULL_RATIO;
        $this->coverUrl = $event->relationLoaded('cover') ? $event->cover?->url() : null;
    }

    public function render(): View
    {
        return view('events::components.card');
    }
}
