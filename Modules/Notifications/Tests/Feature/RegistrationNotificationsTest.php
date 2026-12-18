<?php

namespace Modules\Notifications\Tests\Feature;

use App\Models\User;
use Illuminate\Events\CallQueuedListener;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Queue;
use Modules\Events\Models\Event;
use Modules\Events\Services\EventService;
use Modules\Notifications\Listeners\SendRegistrationNotifications;
use Modules\Notifications\Notifications\EventMessageNotification;
use Modules\Registrations\Models\Registration;
use Tests\TestCase;

class RegistrationNotificationsTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_listener_is_queued_on_the_notifications_queue(): void
    {
        Queue::fake();
        $event = Event::factory()->create();

        $this->actingAs(User::factory()->create())->post(route('registrations.store', $event->id));

        Queue::assertPushedOn('notifications', CallQueuedListener::class,
            fn (CallQueuedListener $job) => $job->class === SendRegistrationNotifications::class);
    }

    public function test_a_confirmed_registration_notifies_the_user(): void
    {
        Notification::fake();
        $user = User::factory()->create();
        $event = Event::factory()->create();

        $this->actingAs($user)->post(route('registrations.store', $event->id));

        Notification::assertSentTo($user, EventMessageNotification::class,
            fn (EventMessageNotification $n) => $n->kind === EventMessageNotification::CONFIRMED
                && $n->checkInCode === Registration::first()->check_in_code);
    }

    public function test_the_promoted_user_is_notified(): void
    {
        Notification::fake();
        $event = Event::factory()->capacity(1)->create();
        [$first, $second] = User::factory()->count(2)->create();
        $this->actingAs($first)->post(route('registrations.store', $event->id));
        $this->actingAs($second)->post(route('registrations.store', $event->id));

        $this->actingAs($first)->delete(route('registrations.destroy', Registration::where('user_id', $first->id)->first()));

        Notification::assertSentTo($second, EventMessageNotification::class,
            fn (EventMessageNotification $n) => $n->kind === EventMessageNotification::PROMOTED);
    }

    public function test_registrants_are_notified_when_the_event_is_cancelled(): void
    {
        Notification::fake();
        $event = Event::factory()->create();
        $registration = Registration::factory()->create(['event_id' => $event->id]);

        $this->app->make(EventService::class)->cancel($event);

        Notification::assertSentTo($registration->user, EventMessageNotification::class,
            fn (EventMessageNotification $n) => $n->kind === EventMessageNotification::EVENT_CANCELLED);
    }

    public function test_the_notification_is_stored_and_listed(): void
    {
        $user = User::factory()->create();
        $event = Event::factory()->create(['title' => 'ورشة الإشعارات']);
        $this->actingAs($user)->post(route('registrations.store', $event->id));

        $this->actingAs($user)->get(route('notifications.index'))
            ->assertOk()
            ->assertSee('ورشة الإشعارات');
    }
}
