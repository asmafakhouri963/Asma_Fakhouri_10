<?php

namespace Modules\Events\Services;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Modules\Core\Contracts\CommunityDirectory;
use Modules\Events\Models\Category;
use Modules\Events\Models\Event;

/**
 * Read side of the Events module (pages and API share it).
 * Results are cached under the "events" tag; EventObserver flushes the tag.
 */
class EventListingService
{
    public const TAG = 'events';

    public const TTL = 600;

    public const PER_PAGE = 9;

    public function __construct(private CommunityDirectory $communities) {}

    /**
     * @param  array{city?: string|null, category?: string|null, type?: string|null, date?: string|null}  $filters
     * @return array{events: LengthAwarePaginator, communities: array<int, \Modules\Core\DTO\CommunitySummary>}
     */
    public function upcoming(array $filters, int $page = 1): array
    {
        $filters = array_filter($filters);
        ksort($filters);
        $key = 'events:upcoming:'.md5(json_encode($filters).'|'.$page);

        return Cache::tags([self::TAG])->remember($key, self::TTL, function () use ($filters, $page) {
            $events = Event::query()
                ->upcoming()
                ->inCity($filters['city'] ?? null)
                ->ofCategory($filters['category'] ?? null)
                ->ofType($filters['type'] ?? null)
                ->onDate($filters['date'] ?? null)
                ->with(['category', 'cover']) // no N+1 on the cards
                ->paginate(self::PER_PAGE, page: $page)
                ->withQueryString();

            return [
                'events' => $events,
                'communities' => $this->communities->summaries($events->pluck('community_id')->all()),
            ];
        });
    }

    /** @return Collection<int, Event> */
    public function upcomingForCommunity(int $communityId, int $limit = 6): Collection
    {
        return Cache::tags([self::TAG])->remember(
            "events:community:{$communityId}",
            self::TTL,
            fn () => Event::query()
                ->upcoming()
                ->forCommunity($communityId)
                ->with(['category', 'cover'])
                ->limit($limit)
                ->get(),
        );
    }

    public function details(Event $event): Event
    {
        return $event->load(['category', 'cover', 'comments.user']);
    }

    /** @return array<string, string> slug => name */
    public function categoryOptions(): array
    {
        return Cache::tags([self::TAG])->remember('events:categories', self::TTL,
            fn () => Category::query()->orderBy('name')->pluck('name', 'slug')->all());
    }

    /** @return array<string, string> city => city */
    public function cityOptions(): array
    {
        return Cache::tags([self::TAG])->remember('events:cities', self::TTL,
            fn () => Event::query()->upcoming()->whereNotNull('city')
                ->reorder()->distinct()->orderBy('city')->pluck('city', 'city')->all());
    }

    public static function flush(): void
    {
        Cache::tags([self::TAG])->flush();
    }
}
