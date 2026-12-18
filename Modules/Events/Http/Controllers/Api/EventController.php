<?php

namespace Modules\Events\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Modules\Core\Http\Controllers\Api\ApiController;
use Modules\Events\Http\Requests\UpcomingEventsRequest;
use Modules\Events\Http\Resources\EventResource;
use Modules\Events\Models\Event;
use Modules\Events\Services\EventListingService;

/**
 * Same service as the web controller; only the response differs.
 */
class EventController extends ApiController
{
    public function __construct(private EventListingService $listing) {}

    public function index(UpcomingEventsRequest $request): JsonResponse
    {
        $result = $this->listing->upcoming($request->filters(), (int) $request->validated('page', 1));

        return $this->paginated(EventResource::collection($result['events']), 'الفعاليات القادمة');
    }

    public function show(Event $event): JsonResponse
    {
        return $this->success(EventResource::make($event->load(['category', 'cover'])), 'تفاصيل الفعالية');
    }
}
