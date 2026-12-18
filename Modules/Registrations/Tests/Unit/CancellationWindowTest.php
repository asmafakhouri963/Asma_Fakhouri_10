<?php

namespace Modules\Registrations\Tests\Unit;

use Carbon\CarbonImmutable;
use Modules\Registrations\Support\CancellationWindow;
use PHPUnit\Framework\TestCase;

class CancellationWindowTest extends TestCase
{
    public function test_cancelling_exactly_three_hours_before_is_allowed(): void
    {
        $start = CarbonImmutable::parse('2026-12-20 18:00');

        $this->assertTrue(CancellationWindow::allows($start, $start->subHours(3)));
    }

    public function test_cancelling_less_than_three_hours_before_is_refused(): void
    {
        $start = CarbonImmutable::parse('2026-12-20 18:00');

        $this->assertFalse(CancellationWindow::allows($start, $start->subHours(2)->subMinutes(59)));
    }
}
