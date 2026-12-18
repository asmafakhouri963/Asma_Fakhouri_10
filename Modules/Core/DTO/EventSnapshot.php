<?php

namespace Modules\Core\DTO;

use Carbon\CarbonImmutable;
use Modules\Core\Contracts\HasSeats;

/**
 * Read-only copy of the data other modules need about an event.
 */
final readonly class EventSnapshot implements HasSeats
{
    public function __construct(
        public int $id,
        public int $communityId,
        public string $title,
        public string $slug,
        public CarbonImmutable $startsAt,
        public CarbonImmutable $endsAt,
        public int $capacity,
        public int $seatsTaken,
        public bool $membersOnly,
        public bool $acceptsRegistrations,
    ) {}

    public function remainingSeats(): int
    {
        return max(0, $this->capacity - $this->seatsTaken);
    }

    public function hasFreeSeat(): bool
    {
        return $this->remainingSeats() > 0;
    }
}
