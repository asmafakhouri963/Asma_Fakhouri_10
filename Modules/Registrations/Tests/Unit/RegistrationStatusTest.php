<?php

namespace Modules\Registrations\Tests\Unit;

use Modules\Registrations\Enums\RegistrationStatus;
use PHPUnit\Framework\TestCase;

class RegistrationStatusTest extends TestCase
{
    public function test_only_confirmed_and_waitlisted_are_active(): void
    {
        $this->assertTrue(RegistrationStatus::Confirmed->isActive());
        $this->assertTrue(RegistrationStatus::Waitlisted->isActive());
        $this->assertFalse(RegistrationStatus::Cancelled->isActive());
        $this->assertFalse(RegistrationStatus::Attended->isActive());
    }

    public function test_statuses_have_arabic_labels(): void
    {
        $this->assertSame('قائمة انتظار', RegistrationStatus::Waitlisted->label());
        $this->assertSame('غاب', RegistrationStatus::Absent->label());
    }
}
