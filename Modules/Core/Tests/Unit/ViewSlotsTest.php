<?php

namespace Modules\Core\Tests\Unit;

use Modules\Core\Support\ViewSlots;
use PHPUnit\Framework\TestCase;

class ViewSlotsTest extends TestCase
{
    public function test_views_are_returned_in_order(): void
    {
        $slots = new ViewSlots;
        $slots->register('nav.links', 'b::nav', 20);
        $slots->register('nav.links', 'a::nav', 10);

        $this->assertSame(['a::nav', 'b::nav'], $slots->views('nav.links'));
    }

    public function test_an_unknown_slot_is_empty(): void
    {
        $this->assertSame([], (new ViewSlots)->views('nothing'));
    }
}
