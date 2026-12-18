<?php

namespace Modules\Core\Tests\Unit;

use Modules\Core\Contracts\HasSeats;
use Modules\Core\Support\SeatsFormatter;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class SeatsFormatterTest extends TestCase
{
    public static function cases(): array
    {
        return [
            'full' => [0, 'ممتلئة'],
            'one' => [1, 'باقي مقعد واحد'],
            'two' => [2, 'باقي مقعدين'],
            'few' => [5, 'باقي 5 مقاعد'],
            'many' => [25, 'باقي 25 مقعد'],
        ];
    }

    #[DataProvider('cases')]
    public function test_it_builds_the_arabic_label(int $remaining, string $expected): void
    {
        $subject = new class($remaining) implements HasSeats
        {
            public function __construct(private int $remaining) {}

            public function remainingSeats(): int
            {
                return $this->remaining;
            }
        };

        $this->assertSame($expected, SeatsFormatter::label($subject));
    }
}
