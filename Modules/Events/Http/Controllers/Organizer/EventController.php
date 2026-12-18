<?php

namespace Modules\Events\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
use Modules\Core\Contracts\CommunityDirectory;
use Modules\Events\Enums\EventType;
use Modules\Events\Http\Requests\StoreEventRequest;
use Modules\Events\Http\Requests\UpdateEventRequest;
use Modules\Events\Models\Category;
use Modules\Events\Models\Event;
use Modules\Events\Services\EventListingService;
use Modules\Events\Services\EventService;

class EventController extends Controller
{
    public function __construct(
        private EventService $events,
        private EventListingService $listing,
        private CommunityDirectory $communities,
    ) {}

    public function index(int $community): View
    {
        Gate::authorize('organize-community', $community);

        return view('events::organizer.index', [
            'community' => $this->communities->find($community),
            'events' => Event::withDrafts()
                ->forCommunity($community)
                ->with(['category', 'cover'])
                ->latest('starts_at')
                ->paginate(15),
        ]);
    }

    public function create(int $community): View
    {
        Gate::authorize('organize-community', $community);

        return view('events::organizer.create', [
            'community' => $this->communities->find($community),
            ...$this->formOptions(),
        ]);
    }

    public function store(StoreEventRequest $request, int $community): RedirectResponse
    {
        $event = $this->events->create($community, $request->user(), $request->validated(), $request->file('cover'));

        return redirect()
            ->route('organizer.events.index', $community)
            ->with('success', "تم إنشاء الفعالية «{$event->title}».");
    }

    public function edit(Event $managedEvent): View
    {
        Gate::authorize('update', $managedEvent);

        return view('events::organizer.edit', [
            'event' => $managedEvent->load('cover'),
            'community' => $this->communities->find($managedEvent->community_id),
            ...$this->formOptions(),
        ]);
    }

    public function update(UpdateEventRequest $request, Event $managedEvent): RedirectResponse
    {
        $this->events->update($managedEvent, $request->validated(), $request->file('cover'));

        return redirect()
            ->route('organizer.events.index', $managedEvent->community_id)
            ->with('success', 'تم حفظ التعديلات.');
    }

    public function publish(Event $managedEvent): RedirectResponse
    {
        Gate::authorize('publish', $managedEvent);
        $this->events->publish($managedEvent);

        return back()->with('success', 'تم نشر الفعالية.');
    }

    public function cancel(Event $managedEvent): RedirectResponse
    {
        Gate::authorize('cancel', $managedEvent);
        $this->events->cancel($managedEvent);

        return back()->with('success', 'تم إلغاء الفعالية وسيتم إبلاغ المسجلين.');
    }

    /** @return array{categories: array<int|string, string>, types: array<string, string>} */
    private function formOptions(): array
    {
        return [
            'categories' => Category::query()->orderBy('name')->pluck('name', 'id')->all(),
            'types' => EventType::options(),
        ];
    }
}
