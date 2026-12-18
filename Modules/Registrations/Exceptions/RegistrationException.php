<?php

namespace Modules\Registrations\Exceptions;

use DomainException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Business rule violations. Rendered as a 422 JSON response for the API
 * and as a redirect with an error flash for web pages, so the controllers
 * stay thin (no try/catch).
 */
class RegistrationException extends DomainException
{
    public static function closed(): self
    {
        return new self('التسجيل مغلق لهذه الفعالية.');
    }

    public static function membersOnly(): self
    {
        return new self('هذه الفعالية لأعضاء المجتمع فقط. انضم للمجتمع أولاً.');
    }

    public static function alreadyRegistered(): self
    {
        return new self('أنت مسجّل في هذه الفعالية مسبقاً.');
    }

    public static function notActive(): self
    {
        return new self('هذا التسجيل غير فعّال.');
    }

    public static function tooLateToCancel(): self
    {
        return new self('لا يمكن الإلغاء قبل أقل من 3 ساعات من بداية الفعالية.');
    }

    public static function invalidCode(): self
    {
        return new self('رمز الدخول غير صحيح أو مستخدم مسبقاً.');
    }

    public function render(Request $request): JsonResponse|RedirectResponse
    {
        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json([
                'success' => false,
                'message' => $this->getMessage(),
                'errors' => null,
            ], 422);
        }

        return back()->with('error', $this->getMessage());
    }
}
