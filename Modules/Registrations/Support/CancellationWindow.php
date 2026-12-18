<?php

namespace Modules\Registrations\Support;

use Carbon\CarbonInterface;

/**
 * Business rule: a registration can be cancelled until 3 hours before the start.
 */
final class CancellationWindow
{
    public const HOURS_BEFORE_START = 3;

    public static function allows(CarbonInterface $startsAt, CarbonInterface $now): bool
    {
        return $now->lessThanOrEqualTo(self::deadline($startsAt));
    }

    public static function deadline(CarbonInterface $startsAt): CarbonInterface
    {
        return $startsAt->copy()->subHours(self::HOURS_BEFORE_START);
    }
}
