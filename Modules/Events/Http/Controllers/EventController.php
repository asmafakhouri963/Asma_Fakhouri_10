<?php

namespace Modules\Events\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\View\View;
use Modules\Core\Contracts\CommunityDirectory;
use Modules\Events\Enums\EventType;
use Modules\Events\Http\Requests\UpcomingEventsRequest;
use Modules\Events\Models\Event;
use Modules\Events\Services\EventListingService;

class EventController extends Controller
{
    public function __construct(private EventListingService $listing) {}

    public function index(UpcomingEventsRequest $request): View
    {
        return view('events::index', [
            ...$this->listing->upcoming($request->filters(), (int) $request->validated('page', 1)),
            'filters' => $request->filters(),
            'categories' => $this->listing->categoryOptions(),
            'cities' => $this->listing->cityOptions(),
            'types' => EventType::options(),
        ]);
    }

    public function show(Event $event, CommunityDirectory $communities): View
    {
        return view('events::show', [
            'event' => $this->listing->details($event),
            'community' => $communities->find($event->community_id),
        ]);
    }
}
