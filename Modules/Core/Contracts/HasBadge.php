<?php

namespace Modules\Core\Contracts;

/**
 * Implemented by status enums so <x-status-badge> can render any of them.
 */
interface HasBadge
{
    /** Arabic label. */
    public function label(): string;

    /** One of: gray, green, yellow, red, blue, purple. */
    public function color(): string;
}
