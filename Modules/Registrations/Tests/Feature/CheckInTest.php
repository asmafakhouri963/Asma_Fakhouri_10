<?php

namespace Modules\Registrations\Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Communities\Models\Community;
use Modules\Events\Models\Event;
use Modules\Registrations\Enums\RegistrationStatus;
use Modules\Registrations\Models\Registration;
use Tests\TestCase;

class CheckInTest extends TestCase
{
    use RefreshDatabase;

    private User $organizer;

    private Event $event;

    protected function setUp(): void
    {
        parent::setUp();

        $this->organizer = User::factory()->create();
        $community = Community::factory()->withOrganizer($this->organizer)->create();
        $this->event = Event::factory()->create(['community_id' => $community->id]);
    }

    public function test_the_organizer_checks_in_an_attendee_with_the_code(): void
    {
        $registration = Registration::factory()->create(['event_id' => $this->event->id, 'check_in_code' => 'ABCD1234']);

        $this->actingAs($this->organizer)
            ->post(route('organizer.registrations.check-in', $this->event->id), ['code' => 'abcd1234'])
            ->assertSessionHas('success');

        $this->assertSame(RegistrationStatus::Attended, $registration->fresh()->status);
        $this->assertNotNull($registration->fresh()->checked_in_at);
    }

    public function test_a_wrong_code_is_refused(): void
    {
        Registration::factory()->create(['event_id' => $this->event->id, 'check_in_code' => 'ABCD1234']);

        $this->actingAs($this->organizer)
            ->post(route('organizer.registrations.check-in', $this->event->id), ['code' => 'ZZZZ9999'])
            ->assertSessionHas('error', 'رمز الدخول غير صحيح أو مستخدم مسبقاً.');
    }

    public function test_a_code_from_another_event_is_refused(): void
    {
        Registration::factory()->create(['check_in_code' => 'OTHER123']); // another event

        $this->actingAs($this->organizer)
            ->post(route('organizer.registrations.check-in', $this->event->id), ['code' => 'OTHER123'])
            ->assertSessionHas('error');
    }

    public function test_the_organizer_sees_the_registrants_list(): void
    {
        $attendee = User::factory()->create(['name' => 'مازن']);
        Registration::factory()->create(['event_id' => $this->event->id, 'user_id' => $attendee->id]);

        $this->actingAs($this->organizer)
            ->get(route('organizer.registrations.index', $this->event->id))
            ->assertOk()
            ->assertSee('مازن');
    }

    public function test_a_member_gets_403_on_the_registrants_page(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('organizer.registrations.index', $this->event->id))
            ->assertForbidden();
    }

    public function test_a_member_cannot_check_in_attendees(): void
    {
        $this->actingAs(User::factory()->create())
            ->post(route('organizer.registrations.check-in', $this->event->id), ['code' => 'ABCD1234'])
            ->assertForbidden();
    }
}
