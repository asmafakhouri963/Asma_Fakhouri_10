<?php

namespace Modules\Registrations\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
use Modules\Core\Contracts\EventCatalog;
use Modules\Registrations\Http\Requests\CheckInRequest;
use Modules\Registrations\Services\RegistrationQueryService;
use Modules\Registrations\Services\RegistrationService;

class RegistrantsController extends Controller
{
    public function index(int $eventId, EventCatalog $events, RegistrationQueryService $queries): View
    {
        $event = $events->find($eventId) ?? abort(404);
        Gate::authorize('organize-community', $event->communityId);

        return view('registrations::organizer.index', [
            'event' => $event,
            'registrants' => $queries->registrants($eventId),
        ]);
    }

    public function checkIn(CheckInRequest $request, int $eventId, RegistrationService $registrations): RedirectResponse
    {
        $registration = $registrations->checkIn($eventId, $request->validated('code'));

        return back()->with('success', 'تم تسجيل حضور '.$registration->user()->value('name').'.');
    }
}
