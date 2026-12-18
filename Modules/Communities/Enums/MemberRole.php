<?php

namespace Modules\Communities\Enums;

use Modules\Core\Contracts\HasBadge;

enum MemberRole: string implements HasBadge
{
    case Organizer = 'organizer';
    case Member = 'member';

    public function label(): string
    {
        return match ($this) {
            self::Organizer => 'منظم',
            self::Member => 'عضو',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Organizer => 'purple',
            self::Member => 'gray',
        };
    }
}
