<?php

namespace Modules\Core\Tests\Feature;

use Modules\Core\Contracts\HasBadge;
use Modules\Core\View\Components\StatusBadge;
use Tests\TestCase;

enum FakeStatus: string implements HasBadge
{
    case Done = 'done';

    public function label(): string
    {
        return 'منجز';
    }

    public function color(): string
    {
        return 'green';
    }
}

class ComponentsTest extends TestCase
{
    public function test_alert_merges_classes_with_attributes_merge(): void
    {
        $this->blade('<x-alert type="error" class="extra" id="a1">خطأ</x-alert>')
            ->assertSee('class="alert alert-error extra"', false)
            ->assertSee('id="a1"', false)
            ->assertSee('خطأ');
    }

    public function test_status_badge_class_component_uses_the_enum_label_and_color(): void
    {
        $this->component(StatusBadge::class, ['status' => FakeStatus::Done])
            ->assertSee('badge-green', false)
            ->assertSee('منجز');
    }

    public function test_form_input_shows_the_old_value_and_the_error(): void
    {
        $this->withViewErrors(['title' => 'العنوان مطلوب'])
            ->blade('<x-form.input name="title" label="العنوان" value="قديم" />')
            ->assertSee('value="قديم"', false)
            ->assertSee('is-invalid', false)
            ->assertSee('العنوان مطلوب');
    }

    public function test_button_renders_a_link_when_href_is_given(): void
    {
        $this->blade('<x-button href="/events" variant="ghost">رجوع</x-button>')
            ->assertSee('<a href="/events" class="btn btn-ghost">', false);
    }
}
