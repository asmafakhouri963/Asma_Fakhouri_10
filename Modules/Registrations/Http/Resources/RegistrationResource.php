<?php

namespace Modules\Registrations\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Core\DTO\EventSnapshot;
use Modules\Core\Support\DateFormatter;

/**
 * @mixin \Modules\Registrations\Models\Registration
 */
class RegistrationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'event_id' => $this->event_id,
            'status' => ['value' => $this->status->value, 'label' => $this->status->label()],
            'waitlist_position' => $this->waitlist_position,
            'check_in_code' => $this->check_in_code,
            'checked_in_at' => DateFormatter::iso($this->checked_in_at),
            'cancelled_at' => DateFormatter::iso($this->cancelled_at),
            'created_at' => DateFormatter::iso($this->created_at),
            'event' => $this->when(
                $this->relationLoaded('eventSnapshot') && $this->eventSnapshot instanceof EventSnapshot,
                fn () => [
                    'title' => $this->eventSnapshot->title,
                    'slug' => $this->eventSnapshot->slug,
                    'starts_at' => DateFormatter::iso($this->eventSnapshot->startsAt),
                ]
            ),
        ];
    }
}
