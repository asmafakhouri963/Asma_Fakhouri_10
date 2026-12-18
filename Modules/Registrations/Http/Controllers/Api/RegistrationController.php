<?php

namespace Modules\Registrations\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Modules\Core\Http\Controllers\Api\ApiController;
use Modules\Registrations\Enums\RegistrationStatus;
use Modules\Registrations\Http\Resources\RegistrationResource;
use Modules\Registrations\Models\Registration;
use Modules\Registrations\Services\RegistrationQueryService;
use Modules\Registrations\Services\RegistrationService;

/**
 * Same services as the web controller; only the response differs.
 */
class RegistrationController extends ApiController
{
    public function __construct(private RegistrationService $registrations) {}

    public function index(Request $request, RegistrationQueryService $queries): JsonResponse
    {
        return $this->paginated(
            RegistrationResource::collection($queries->forUser($request->user())),
            'تسجيلاتي'
        );
    }

    public function store(Request $request, int $eventId): JsonResponse
    {
        $registration = $this->registrations->register($request->user(), $eventId);

        $message = $registration->status === RegistrationStatus::Confirmed
            ? 'تم تأكيد التسجيل'
            : 'تمت الإضافة إلى قائمة الانتظار';

        return $this->success(RegistrationResource::make($registration), $message, 201);
    }

    public function destroy(Registration $registration): JsonResponse
    {
        Gate::authorize('cancel', $registration);

        return $this->success(
            RegistrationResource::make($this->registrations->cancel($registration)),
            'تم إلغاء التسجيل'
        );
    }
}
