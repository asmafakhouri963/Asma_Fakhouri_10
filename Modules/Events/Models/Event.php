<?php

namespace Modules\Events\Models;

use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Attributes\ScopedBy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Modules\Core\Contracts\HasSeats;
use Modules\Core\DTO\EventSnapshot;
use Modules\Core\Models\Concerns\HasComments;
use Modules\Core\Models\Concerns\HasMedia;
use Modules\Events\Database\Factories\EventFactory;
use Modules\Events\Enums\EventStatus;
use Modules\Events\Enums\EventType;
use Modules\Events\Models\Scopes\PublishedScope;

#[ScopedBy([PublishedScope::class])]
class Event extends Model implements HasSeats
{
    use HasComments, HasFactory, HasMedia, SoftDeletes;

    /*
     * status, slug, seats_taken, community_id and created_by are NOT fillable:
     * they are set by EventService / EventObserver / EventCatalog only.
     */
    protected $fillable = [
        'category_id',
        'title',
        'description',
        'type',
        'city',
        'venue',
        'online_url',
        'starts_at',
        'ends_at',
        'capacity',
        'members_only',
    ];

    protected $attributes = [
        'status' => 'draft',
        'seats_taken' => 0,
        'members_only' => false,
    ];

    protected function casts(): array
    {
        return [
            'status' => EventStatus::class,
            'type' => EventType::class,
            'starts_at' => 'immutable_datetime',
            'ends_at' => 'immutable_datetime',
            'cancelled_at' => 'immutable_datetime',
            'capacity' => 'integer',
            'seats_taken' => 'integer',
            'members_only' => 'boolean',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /* ----------------------------------------------------------------- */
    /* Local scopes                                                       */
    /* ----------------------------------------------------------------- */

    /** Includes drafts (removes the global PublishedScope). */
    public function scopeWithDrafts(Builder $query): Builder
    {
        return $query->withoutGlobalScope(PublishedScope::class);
    }

    public function scopeUpcoming(Builder $query): Builder
    {
        return $query->whereIn('status', EventStatus::open())
            ->where('starts_at', '>', now())
            ->orderBy('starts_at');
    }

    public function scopeInCity(Builder $query, ?string $city): Builder
    {
        return $query->when($city, fn (Builder $q) => $q->where('city', $city));
    }

    public function scopeOfCategory(Builder $query, ?string $categorySlug): Builder
    {
        return $query->when($categorySlug, fn (Builder $q) => $q->whereHas(
            'category', fn (Builder $c) => $c->where('slug', $categorySlug)
        ));
    }

    public function scopeOfType(Builder $query, ?string $type): Builder
    {
        return $query->when($type, fn (Builder $q) => $q->where('type', $type));
    }

    /** A calendar day in Damascus time, converted to a UTC range. */
    public function scopeOnDate(Builder $query, ?string $date): Builder
    {
        return $query->when($date, function (Builder $q) use ($date) {
            $start = Carbon::parse($date, config('app.display_timezone'))->startOfDay();

            return $q->whereBetween('starts_at', [$start->copy()->utc(), $start->copy()->endOfDay()->utc()]);
        });
    }

    public function scopeForCommunity(Builder $query, int $communityId): Builder
    {
        return $query->where('community_id', $communityId);
    }

    /* ----------------------------------------------------------------- */
    /* Domain helpers                                                     */
    /* ----------------------------------------------------------------- */

    public function remainingSeats(): int
    {
        return max(0, $this->capacity - $this->seats_taken);
    }

    public function acceptsRegistrations(): bool
    {
        return $this->status->isOpen() && $this->starts_at->isFuture();
    }

    /** Value for <input type="datetime-local"> in Damascus time. */
    public function localInputValue(string $attribute): ?string
    {
        /** @var CarbonImmutable|null $value */
        $value = $this->getAttribute($attribute);

        return $value?->setTimezone(config('app.display_timezone'))->format('Y-m-d\TH:i');
    }

    public function toSnapshot(): EventSnapshot
    {
        return new EventSnapshot(
            id: $this->id,
            communityId: $this->community_id,
            title: $this->title,
            slug: $this->slug,
            startsAt: $this->starts_at,
            endsAt: $this->ends_at,
            capacity: $this->capacity,
            seatsTaken: $this->seats_taken,
            membersOnly: $this->members_only,
            acceptsRegistrations: $this->acceptsRegistrations(),
        );
    }

    protected static function newFactory(): EventFactory
    {
        return EventFactory::new();
    }
}
