<?php

namespace Modules\Communities\Tests\Unit;

use Modules\Communities\Enums\MemberRole;
use PHPUnit\Framework\TestCase;

class MemberRoleTest extends TestCase
{
    public function test_roles_have_arabic_labels_and_colors(): void
    {
        $this->assertSame('منظم', MemberRole::Organizer->label());
        $this->assertSame('عضو', MemberRole::Member->label());
        $this->assertSame('purple', MemberRole::Organizer->color());
    }
}
