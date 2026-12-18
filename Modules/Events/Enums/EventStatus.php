<?php

namespace Modules\Events\Enums;

use Modules\Core\Contracts\HasBadge;

enum EventStatus: string implements HasBadge
{
    case Draft = 'draft';
    case Published = 'published';
    case Full = 'full';
    case Cancelled = 'cancelled';
    case Ended = 'ended';

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'مسودة',
            self::Published => 'منشورة',
            self::Full => 'ممتلئة',
            self::Cancelled => 'ملغاة',
            self::Ended => 'منتهية',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Draft => 'gray',
            self::Published => 'green',
            self::Full => 'yellow',
            self::Cancelled => 'red',
            self::Ended => 'blue',
        };
    }

    /** Statuses visible to the public and open for RSVP (full → waitlist). */
    public static function open(): array
    {
        return [self::Published->value, self::Full->value];
    }

    public function isOpen(): bool
    {
        return in_array($this->value, self::open(), true);
    }

    public function canBePublished(): bool
    {
        return $this === self::Draft;
    }

    public function canBeCancelled(): bool
    {
        return in_array($this, [self::Draft, self::Published, self::Full], true);
    }
}
