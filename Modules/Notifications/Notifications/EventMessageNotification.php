<?php

namespace Modules\Notifications\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Modules\Core\Support\DateFormatter;

/**
 * One notification class for every event-related message.
 * Sent on the "notifications" queue (Redis + Horizon).
 */
class EventMessageNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public const CONFIRMED = 'confirmed';
    public const PROMOTED = 'promoted';
    public const REMINDER = 'reminder';
    public const EVENT_CANCELLED = 'event_cancelled';

    public function __construct(
        public readonly string $kind,
        public readonly string $eventTitle,
        public readonly string $startsAt,
        public readonly ?string $checkInCode = null,
    ) {
        $this->onQueue('notifications');
        $this->afterCommit();
    }

    /** @return array<int, string> */
    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function subject(): string
    {
        return match ($this->kind) {
            self::CONFIRMED => "تم تأكيد تسجيلك: {$this->eventTitle}",
            self::PROMOTED => "خبر سار! تم تأكيد مقعدك في {$this->eventTitle}",
            self::REMINDER => "تذكير: {$this->eventTitle} خلال 24 ساعة",
            self::EVENT_CANCELLED => "تم إلغاء الفعالية: {$this->eventTitle}",
            default => $this->eventTitle,
        };
    }

    public function toMail(object $notifiable): MailMessage
    {
        $mail = (new MailMessage)
            ->subject($this->subject())
            ->greeting("مرحباً {$notifiable->name}")
            ->line('الموعد: '.DateFormatter::format($this->startsAt).' (بتوقيت دمشق)');

        if ($this->checkInCode && $this->kind !== self::EVENT_CANCELLED) {
            $mail->line("رمز الدخول: {$this->checkInCode}");
        }

        return $mail->salutation('فريق لَمّة');
    }

    /** @return array<string, mixed> */
    public function toArray(object $notifiable): array
    {
        return [
            'kind' => $this->kind,
            'title' => $this->subject(),
            'event_title' => $this->eventTitle,
            'starts_at' => $this->startsAt,
            'check_in_code' => $this->checkInCode,
        ];
    }
}
