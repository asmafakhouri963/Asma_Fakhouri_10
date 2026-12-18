<?php

namespace Modules\Core\Support;

use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;

/**
 * One place for date formatting: always in the display timezone (Damascus).
 * Used by the @datetime directive and by API resources.
 */
class DateFormatter
{
    public const FORMATS = [
        'datetime' => 'd/m/Y H:i',
        'date' => 'd/m/Y',
        'time' => 'H:i',
    ];

    public static function format(CarbonInterface|string|null $value, string $style = 'datetime'): string
    {
        if ($value === null || $value === '') {
            return '—';
        }

        $date = $value instanceof CarbonInterface ? $value : Carbon::parse($value);

        return $date->copy()
            ->setTimezone(config('app.display_timezone'))
            ->format(self::FORMATS[$style] ?? self::FORMATS['datetime']);
    }

    public static function iso(?CarbonInterface $value): ?string
    {
        return $value?->copy()->setTimezone(config('app.display_timezone'))->toIso8601String();
    }
}
