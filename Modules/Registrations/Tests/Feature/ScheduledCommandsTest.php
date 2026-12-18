<?php

namespace Modules\Registrations\Tests\Feature;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event as EventBus;
use Modules\Events\Enums\EventStatus;
use Modules\Events\Models\Event;
use Modules\Events\Services\EventService;
use Modules\Registrations\Enums\RegistrationStatus;
use Modules\Registrations\Events\RegistrationReminderDue;
use Modules\Registrations\Models\Registration;
use Tests\TestCase;

class ScheduledCommandsTest extends TestCase
{
    use RefreshDatabase;

    public function test_reminders_are_sent_once_for_events_within_24_hours(): void
    {
        EventBus::fake([RegistrationReminderDue::class]);
        $soon = Event::factory()->startingIn(20)->create();
        $later = Event::factory()->startingIn(72)->create();
        $registration = Registration::factory()->create(['event_id' => $soon->id]);
        Registration::factory()->create(['event_id' => $later->id]);

        $this->artisan('registrations:remind')->assertSuccessful();
        $this->artisan('registrations:remind')->assertSuccessful(); // second run: nothing new

        EventBus::assertDispatchedTimes(RegistrationReminderDue::class, 1);
        $this->assertNotNull($registration->fresh()->reminded_at);
    }

    public function test_finalize_ends_past_events_and_marks_absences(): void
    {
        $event = Event::factory()->past()->create();
        $noShow = Registration::factory()->create(['event_id' => $event->id]);
        $attended = Registration::factory()->create(['event_id' => $event->id, 'status' => RegistrationStatus::Attended]);

        $this->artisan('events:finalize')->assertSuccessful();

        $this->assertSame(EventStatus::Ended, $event->fresh()->status);
        $this->assertSame(RegistrationStatus::Absent, $noShow->fresh()->status);
        $this->assertSame(RegistrationStatus::Attended, $attended->fresh()->status);
    }

    public function test_cancelling_an_event_cancels_its_registrations(): void
    {
        $event = Event::factory()->create();
        $registration = Registration::factory()->create(['event_id' => $event->id]);

        $this->app->make(EventService::class)->cancel($event);

        $this->assertSame(RegistrationStatus::Cancelled, $registration->fresh()->status);
    }

    public function test_both_commands_are_scheduled_without_overlapping(): void
    {
        $events = collect($this->app->make(Schedule::class)->events());

        foreach (['events:finalize', 'registrations:remind'] as $command) {
            $scheduled = $events->first(fn ($e) => str_contains((string) $e->command, $command));
            $this->assertNotNull($scheduled, "{$command} is not scheduled");
            $this->assertTrue($scheduled->withoutOverlapping, "{$command} can overlap");
        }
    }
}
