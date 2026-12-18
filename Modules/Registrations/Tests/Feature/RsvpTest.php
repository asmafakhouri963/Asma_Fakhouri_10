<?php

namespace Modules\Registrations\Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Communities\Models\Community;
use Modules\Events\Enums\EventStatus;
use Modules\Events\Models\Event;
use Modules\Registrations\Enums\RegistrationStatus;
use Modules\Registrations\Models\Registration;
use Tests\TestCase;

class RsvpTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_user_gets_a_confirmed_seat_and_a_check_in_code(): void
    {
        $user = User::factory()->create();
        $event = Event::factory()->capacity(5)->create();

        $this->actingAs($user)
            ->post(route('registrations.store', $event->id))
            ->assertRedirect()
            ->assertSessionHas('success');

        $registration = Registration::firstOrFail();
        $this->assertSame(RegistrationStatus::Confirmed, $registration->status);
        $this->assertNotNull($registration->check_in_code);
        $this->assertSame(1, $event->fresh()->seats_taken);
    }

    public function test_taking_the_last_seat_marks_the_event_full(): void
    {
        $event = Event::factory()->capacity(1)->create();

        $this->actingAs(User::factory()->create())->post(route('registrations.store', $event->id));

        $this->assertSame(EventStatus::Full, $event->fresh()->status);
    }

    public function test_a_full_event_puts_the_user_on_the_waitlist(): void
    {
        $event = Event::factory()->capacity(1)->create();
        $this->actingAs(User::factory()->create())->post(route('registrations.store', $event->id));

        $late = User::factory()->create();
        $this->actingAs($late)->post(route('registrations.store', $event->id));

        $registration = Registration::where('user_id', $late->id)->firstOrFail();
        $this->assertSame(RegistrationStatus::Waitlisted, $registration->status);
        $this->assertSame(1, $registration->waitlist_position);
        $this->assertSame(1, $event->fresh()->seats_taken);
    }

    public function test_registering_twice_is_refused(): void
    {
        $user = User::factory()->create();
        $event = Event::factory()->create();
        $this->actingAs($user)->post(route('registrations.store', $event->id));

        $this->actingAs($user)
            ->post(route('registrations.store', $event->id))
            ->assertSessionHas('error', 'أنت مسجّل في هذه الفعالية مسبقاً.');

        $this->assertDatabaseCount('registrations', 1);
    }

    public function test_a_non_member_cannot_register_for_a_members_only_event(): void
    {
        $event = Event::factory()->membersOnly()->create();

        $this->actingAs(User::factory()->create())
            ->post(route('registrations.store', $event->id))
            ->assertSessionHas('error', 'هذه الفعالية لأعضاء المجتمع فقط. انضم للمجتمع أولاً.');

        $this->assertDatabaseCount('registrations', 0);
    }

    public function test_a_member_can_register_for_a_members_only_event(): void
    {
        $member = User::factory()->create();
        $community = Community::factory()->withMember($member)->create();
        $event = Event::factory()->membersOnly()->create(['community_id' => $community->id]);

        $this->actingAs($member)->post(route('registrations.store', $event->id));

        $this->assertDatabaseHas('registrations', ['user_id' => $member->id, 'status' => 'confirmed']);
    }

    public function test_a_guest_is_redirected_to_login(): void
    {
        $event = Event::factory()->create();

        $this->post(route('registrations.store', $event->id))->assertRedirect(route('login'));
    }

    public function test_rsvp_is_rate_limited(): void
    {
        $user = User::factory()->create();
        $event = Event::factory()->create();

        for ($i = 0; $i < 10; $i++) {
            $this->actingAs($user)->post(route('registrations.store', $event->id))->assertRedirect();
        }

        $this->actingAs($user)->post(route('registrations.store', $event->id))->assertStatus(429);
    }
}
