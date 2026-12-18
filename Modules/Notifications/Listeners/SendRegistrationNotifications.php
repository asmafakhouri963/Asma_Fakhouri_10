<?php

namespace Modules\Notifications\Listeners;

use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Events\Dispatcher;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Notification;
use Modules\Notifications\Notifications\EventMessageNotification;
use Modules\Registrations\Events\EventRegistrationsCancelled;
use Modules\Registrations\Events\RegistrationConfirmed;
use Modules\Registrations\Events\RegistrationReminderDue;
use Modules\Registrations\Events\WaitlistPromoted;

/**
 * Event subscriber: one queued listener class for all registration events.
 * Runs in the background on the "notifications" queue (Redis + Horizon).
 */
class SendRegistrationNotifications implements ShouldQueue
{
    use InteractsWithQueue;

    public string $queue = 'notifications';

    public int $tries = 3;

    public function handleConfirmed(RegistrationConfirmed $event): void
    {
        $this->notify($event->userId, new EventMessageNotification(
            EventMessageNotification::CONFIRMED, $event->eventTitle, $event->startsAt, $event->checkInCode,
        ));
    }

    public function handlePromoted(WaitlistPromoted $event): void
    {
        $this->notify($event->userId, new EventMessageNotification(
            EventMessageNotification::PROMOTED, $event->eventTitle, $event->startsAt, $event->checkInCode,
        ));
    }

    public function handleReminder(RegistrationReminderDue $event): void
    {
        $this->notify($event->userId, new EventMessageNotification(
            EventMessageNotification::REMINDER, $event->eventTitle, $event->startsAt, $event->checkInCode,
        ));
    }

    public function handleEventCancelled(EventRegistrationsCancelled $event): void
    {
        Notification::send(
            User::query()->whereIn('id', $event->userIds)->get(),
            new EventMessageNotification(EventMessageNotification::EVENT_CANCELLED, $event->eventTitle, $event->startsAt),
        );
    }

    /** @return array<class-string, string> */
    public function subscribe(Dispatcher $events): array
    {
        return [
            RegistrationConfirmed::class => 'handleConfirmed',
            WaitlistPromoted::class => 'handlePromoted',
            RegistrationReminderDue::class => 'handleReminder',
            EventRegistrationsCancelled::class => 'handleEventCancelled',
        ];
    }

    private function notify(int $userId, EventMessageNotification $notification): void
    {
        User::query()->find($userId)?->notify($notification);
    }
}
