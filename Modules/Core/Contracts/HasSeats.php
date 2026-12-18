<?php

namespace Modules\Core\Contracts;

/**
 * Anything that has limited seats (an Event model, an EventSnapshot DTO).
 * Lets the Core @seats directive work without knowing the Events module.
 */
interface HasSeats
{
    public function remainingSeats(): int;
}
