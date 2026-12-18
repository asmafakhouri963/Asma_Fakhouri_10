<?php

namespace Modules\Events\Enums;

use Modules\Core\Contracts\HasBadge;

enum EventType: string implements HasBadge
{
    case InPerson = 'in_person';
    case Online = 'online';

    public function label(): string
    {
        return match ($this) {
            self::InPerson => 'حضوري',
            self::Online => 'أونلاين',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::InPerson => 'purple',
            self::Online => 'blue',
        };
    }

    /** @return array<string, string> value => Arabic label, for <x-form.select> */
    public static function options(): array
    {
        return collect(self::cases())->mapWithKeys(fn (self $t) => [$t->value => $t->label()])->all();
    }
}
