<?php

namespace Modules\Registrations\Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event as EventBus;
use Modules\Events\Enums\EventStatus;
use Modules\Events\Models\Event;
use Modules\Registrations\Enums\RegistrationStatus;
use Modules\Registrations\Events\WaitlistPromoted;
use Modules\Registrations\Models\Registration;
use Tests\TestCase;

class CancellationTest extends TestCase
{
    use RefreshDatabase;

    public function test_cancelling_promotes_the_first_person_on_the_waitlist(): void
    {
        EventBus::fake([WaitlistPromoted::class]);

        $event = Event::factory()->capacity(1)->create();
        [$a, $b, $c] = User::factory()->count(3)->create();
        foreach ([$a, $b, $c] as $user) {
            $this->actingAs($user)->post(route('registrations.store', $event->id));
        }

        $registrationA = Registration::where('user_id', $a->id)->first();
        $this->actingAs($a)->delete(route('registrations.destroy', $registrationA))->assertSessionHas('success');

        $this->assertSame(RegistrationStatus::Cancelled, $registrationA->fresh()->status);
        $this->assertSame(RegistrationStatus::Confirmed, Registration::where('user_id', $b->id)->first()->status);
        $this->assertSame(RegistrationStatus::Waitlisted, Registration::where('user_id', $c->id)->first()->status);
        $this->assertSame(1, $event->fresh()->seats_taken);
        EventBus::assertDispatched(WaitlistPromoted::class, fn ($e) => $e->userId === $b->id);
    }

    public function test_cancelling_with_an_empty_waitlist_frees_the_seat(): void
    {
        $user = User::factory()->create();
        $event = Event::factory()->capacity(1)->create();
        $this->actingAs($user)->post(route('registrations.store', $event->id));
        $this->assertSame(EventStatus::Full, $event->fresh()->status);

        $this->actingAs($user)->delete(route('registrations.destroy', Registration::first()));

        $this->assertSame(0, $event->fresh()->seats_taken);
        $this->assertSame(EventStatus::Published, $event->fresh()->status);
    }

    public function test_cancelling_less_than_three_hours_before_start_is_refused(): void
    {
        $user = User::factory()->create();
        $event = Event::factory()->startingIn(2)->create();
        $registration = Registration::factory()->create(['event_id' => $event->id, 'user_id' => $user->id]);

        $this->actingAs($user)
            ->delete(route('registrations.destroy', $registration))
            ->assertSessionHas('error', 'لا يمكن الإلغاء قبل أقل من 3 ساعات من بداية الفعالية.');

        $this->assertSame(RegistrationStatus::Confirmed, $registration->fresh()->status);
    }

    public function test_a_user_cannot_cancel_someone_elses_registration(): void
    {
        $registration = Registration::factory()->create();

        $this->actingAs(User::factory()->create())
            ->delete(route('registrations.destroy', $registration))
            ->assertForbidden();
    }
}
