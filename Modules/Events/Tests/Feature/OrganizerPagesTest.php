<?php

namespace Modules\Events\Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Communities\Models\Community;
use Modules\Events\Models\Event;
use Tests\TestCase;

/**
 * The organizer pages render with the organizer layout and its slots.
 */
class OrganizerPagesTest extends TestCase
{
    use RefreshDatabase;

    private User $organizer;

    private Community $community;

    protected function setUp(): void
    {
        parent::setUp();

        $this->organizer = User::factory()->create();
        $this->community = Community::factory()->withOrganizer($this->organizer)->create();
    }

    public function test_the_events_table_shows_drafts_too(): void
    {
        Event::factory()->draft()->create(['community_id' => $this->community->id, 'title' => 'مسودة الهاكاثون']);

        $this->actingAs($this->organizer)
            ->get(route('organizer.events.index', $this->community->id))
            ->assertOk()
            ->assertSee('مسودة الهاكاثون')
            ->assertSee('مسودة')
            ->assertSee('المسجلون والحضور'); // button added by the Registrations module
    }

    public function test_the_create_page_renders_the_shared_form(): void
    {
        $this->actingAs($this->organizer)
            ->get(route('organizer.events.create', $this->community->id))
            ->assertOk()
            ->assertSee('name="cover"', false)
            ->assertSee('إنشاء الفعالية');
    }

    public function test_the_edit_page_is_prefilled_in_damascus_time(): void
    {
        $event = Event::factory()->create([
            'community_id' => $this->community->id,
            'starts_at' => '2027-01-10 15:00:00', // UTC
            'ends_at' => '2027-01-10 17:00:00',
        ]);

        $this->actingAs($this->organizer)
            ->get(route('organizer.events.edit', $event->id))
            ->assertOk()
            ->assertSee('value="2027-01-10T18:00"', false);
    }

    public function test_a_forbidden_page_uses_the_app_layout(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('organizer.events.index', $this->community->id))
            ->assertForbidden()
            ->assertSee('ليس لديك صلاحية للوصول إلى هذه الصفحة.');
    }
}
