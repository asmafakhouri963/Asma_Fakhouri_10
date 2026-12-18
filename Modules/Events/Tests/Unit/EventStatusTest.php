<?php

namespace Modules\Events\Tests\Unit;

use Modules\Events\Enums\EventStatus;
use PHPUnit\Framework\TestCase;

class EventStatusTest extends TestCase
{
    public function test_only_published_and_full_are_open(): void
    {
        $this->assertTrue(EventStatus::Published->isOpen());
        $this->assertTrue(EventStatus::Full->isOpen());
        $this->assertFalse(EventStatus::Draft->isOpen());
        $this->assertFalse(EventStatus::Cancelled->isOpen());
        $this->assertFalse(EventStatus::Ended->isOpen());
    }

    public function test_every_status_has_an_arabic_label(): void
    {
        $this->assertSame('ممتلئة', EventStatus::Full->label());
        $this->assertSame('ملغاة', EventStatus::Cancelled->label());
        $this->assertSame('red', EventStatus::Cancelled->color());
    }

    public function test_ended_and_cancelled_events_cannot_be_cancelled(): void
    {
        $this->assertFalse(EventStatus::Ended->canBeCancelled());
        $this->assertFalse(EventStatus::Cancelled->canBeCancelled());
        $this->assertTrue(EventStatus::Published->canBeCancelled());
    }
}
