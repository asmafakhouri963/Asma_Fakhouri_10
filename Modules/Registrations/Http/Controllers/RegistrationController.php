<?php

namespace Modules\Registrations\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
use Modules\Registrations\Enums\RegistrationStatus;
use Modules\Registrations\Models\Registration;
use Modules\Registrations\Services\RegistrationQueryService;
use Modules\Registrations\Services\RegistrationService;

/**
 * Thin controller: business rules live in RegistrationService, and rule
 * violations (RegistrationException) render themselves as a redirect.
 */
class RegistrationController extends Controller
{
    public function __construct(private RegistrationService $registrations) {}

    public function store(Request $request, int $eventId): RedirectResponse
    {
        $registration = $this->registrations->register($request->user(), $eventId);

        return back()->with('success', $registration->status === RegistrationStatus::Confirmed
            ? "تم تأكيد تسجيلك. رمز الدخول: {$registration->check_in_code}"
            : 'المقاعد ممتلئة، تمت إضافتك إلى قائمة الانتظار.');
    }

    public function destroy(Registration $registration): RedirectResponse
    {
        Gate::authorize('cancel', $registration);

        $this->registrations->cancel($registration);

        return back()->with('success', 'تم إلغاء تسجيلك.');
    }

    public function mine(Request $request, RegistrationQueryService $queries): View
    {
        return view('registrations::mine', [
            'registrations' => $queries->forUser($request->user()),
        ]);
    }
}
