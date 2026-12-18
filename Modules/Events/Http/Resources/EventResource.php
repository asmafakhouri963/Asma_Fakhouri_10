<?php

namespace Modules\Events\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Core\Support\DateFormatter;

/**
 * @mixin \Modules\Events\Models\Event
 */
class EventResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'description' => $this->description,
            'type' => ['value' => $this->type->value, 'label' => $this->type->label()],
            'status' => ['value' => $this->status->value, 'label' => $this->status->label()],
            'city' => $this->city,
            'venue' => $this->venue,
            'online_url' => $this->online_url,
            'starts_at' => DateFormatter::iso($this->starts_at),
            'ends_at' => DateFormatter::iso($this->ends_at),
            'capacity' => $this->capacity,
            'seats_taken' => $this->seats_taken,
            'remaining_seats' => $this->remainingSeats(),
            'members_only' => $this->members_only,
            'community_id' => $this->community_id,
            'category' => $this->whenLoaded('category', fn () => [
                'id' => $this->category->id,
                'name' => $this->category->name,
                'slug' => $this->category->slug,
            ]),
            'cover_url' => $this->whenLoaded('cover', fn () => $this->cover?->url()),
        ];
    }
}
