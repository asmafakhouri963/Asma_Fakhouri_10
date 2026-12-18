<?php

namespace Modules\Registrations\Enums;

use Modules\Core\Contracts\HasBadge;

enum RegistrationStatus: string implements HasBadge
{
    case Confirmed = 'confirmed';
    case Waitlisted = 'waitlisted';
    case Cancelled = 'cancelled';
    case Attended = 'attended';
    case Absent = 'absent';

    public function label(): string
    {
        return match ($this) {
            self::Confirmed => 'مؤكد',
            self::Waitlisted => 'قائمة انتظار',
            self::Cancelled => 'ملغى',
            self::Attended => 'حضر',
            self::Absent => 'غاب',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Confirmed => 'green',
            self::Waitlisted => 'yellow',
            self::Cancelled => 'gray',
            self::Attended => 'blue',
            self::Absent => 'red',
        };
    }

    /** Still holds a seat or a place in the waitlist. */
    public function isActive(): bool
    {
        return $this === self::Confirmed || $this === self::Waitlisted;
    }

    /** Statuses that occupy a seat. */
    public static function seated(): array
    {
        return [self::Confirmed->value, self::Attended->value];
    }
}
