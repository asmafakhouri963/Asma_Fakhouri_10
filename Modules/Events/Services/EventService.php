<?php

namespace Modules\Events\Services;

use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Modules\Core\Services\MediaService;
use Modules\Events\Enums\EventStatus;
use Modules\Events\Events\EventCancelled;
use Modules\Events\Models\Event;

/**
 * Write side of the Events module. Used by the organizer controllers.
 */
class EventService
{
    public function __construct(private MediaService $media) {}

    /**
     * @param  array<string, mixed>  $data  validated data from StoreEventRequest
     */
    public function create(int $communityId, User $organizer, array $data, ?UploadedFile $cover = null): Event
    {
        return DB::transaction(function () use ($communityId, $organizer, $data, $cover) {
            $event = new Event($this->normalize($data));
            $event->community_id = $communityId;
            $event->created_by = $organizer->id;
            $event->status = ($data['publish'] ?? false) ? EventStatus::Published : EventStatus::Draft;
            $event->save();

            if ($cover) {
                $this->media->replace($event, 'cover', $cover, 'covers');
            }

            return $event;
        });
    }

    /**
     * @param  array<string, mixed>  $data  validated data from UpdateEventRequest
     */
    public function update(Event $event, array $data, ?UploadedFile $cover = null): Event
    {
        return DB::transaction(function () use ($event, $data, $cover) {
            $event = Event::withDrafts()->lockForUpdate()->findOrFail($event->id);

            if ((int) $data['capacity'] < $event->seats_taken) {
                throw ValidationException::withMessages([
                    'capacity' => "لا يمكن تقليل المقاعد إلى أقل من عدد المسجلين ({$event->seats_taken}).",
                ]);
            }

            $event->fill($this->normalize($data));
            $this->syncFullStatus($event);
            $event->save();

            if ($cover) {
                $this->media->replace($event, 'cover', $cover, 'covers');
            }

            return $event;
        });
    }

    public function publish(Event $event): Event
    {
        if ($event->status !== EventStatus::Draft) {
            throw ValidationException::withMessages(['status' => 'يمكن نشر المسودات فقط.']);
        }

        $event->status = EventStatus::Published;
        $this->syncFullStatus($event);
        $event->save();

        return $event;
    }

    public function cancel(Event $event): Event
    {
        if (! $event->status->canBeCancelled()) {
            throw ValidationException::withMessages(['status' => 'لا يمكن إلغاء هذه الفعالية.']);
        }

        return DB::transaction(function () use ($event) {
            $event->status = EventStatus::Cancelled;
            $event->cancelled_at = now();
            $event->save();

            // Dispatched after commit (ShouldDispatchAfterCommit).
            EventCancelled::dispatch($event->id, $event->title, $event->starts_at->toIso8601String());

            return $event;
        });
    }

    private function syncFullStatus(Event $event): void
    {
        if (! $event->status->isOpen()) {
            return;
        }

        $event->status = $event->remainingSeats() === 0 ? EventStatus::Full : EventStatus::Published;
    }

    /**
     * Form dates are typed in Damascus time; the database stores UTC.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function normalize(array $data): array
    {
        $tz = config('app.display_timezone');

        $data['starts_at'] = Carbon::parse($data['starts_at'], $tz)->utc();
        $data['ends_at'] = Carbon::parse($data['ends_at'], $tz)->utc();
        $data['members_only'] = (bool) ($data['members_only'] ?? false);

        // Keep only the fields that match the event type.
        if ($data['type'] === 'online') {
            $data['city'] = null;
            $data['venue'] = null;
        } else {
            $data['online_url'] = null;
        }

        return Arr::except($data, ['cover', 'publish']);
    }
}
