<?php

namespace Modules\Core\Tests\Unit;

use Illuminate\Support\Carbon;
use Modules\Core\Support\DateFormatter;
use Tests\TestCase;

class DateFormatterTest extends TestCase
{
    public function test_it_converts_utc_to_damascus_time(): void
    {
        $utc = Carbon::parse('2026-12-11 15:00:00', 'UTC');

        $this->assertSame('11/12/2026 18:00', DateFormatter::format($utc));
    }

    public function test_it_returns_a_dash_for_null(): void
    {
        $this->assertSame('—', DateFormatter::format(null));
    }
}
