<?php

namespace Modules\Core\Support;

use Modules\Core\Contracts\HasSeats;

/**
 * Text used by the @seats directive.
 */
class SeatsFormatter
{
    public static function label(HasSeats $subject): string
    {
        $remaining = $subject->remainingSeats();

        return match (true) {
            $remaining <= 0 => 'ممتلئة',
            $remaining === 1 => 'باقي مقعد واحد',
            $remaining === 2 => 'باقي مقعدين',
            $remaining <= 10 => "باقي {$remaining} مقاعد",
            default => "باقي {$remaining} مقعد",
        };
    }
}
