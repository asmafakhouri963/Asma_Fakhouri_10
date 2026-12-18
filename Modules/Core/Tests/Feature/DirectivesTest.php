<?php

namespace Modules\Core\Tests\Feature;

use Illuminate\Support\Carbon;
use Modules\Core\Contracts\HasSeats;
use Tests\TestCase;

/**
 * Renders directives to HTML without a browser ($this->blade()).
 */
class DirectivesTest extends TestCase
{
    public function test_datetime_directive_renders_in_damascus_time(): void
    {
        $this->blade('<p>@datetime($date)</p>', ['date' => Carbon::parse('2026-12-11 15:00:00', 'UTC')])
            ->assertSee('<p>11/12/2026 18:00</p>', false);
    }

    public function test_datetime_directive_supports_the_date_style(): void
    {
        $this->blade("@datetime(\$date, 'date')", ['date' => Carbon::parse('2026-12-11 22:30:00', 'UTC')])
            ->assertSee('12/12/2026'); // 01:30 the next day in Damascus
    }

    public function test_seats_directive_renders_full(): void
    {
        $full = new class implements HasSeats
        {
            public function remainingSeats(): int
            {
                return 0;
            }
        };

        $this->blade('@seats($event)', ['event' => $full])->assertSee('ممتلئة');
    }
}
