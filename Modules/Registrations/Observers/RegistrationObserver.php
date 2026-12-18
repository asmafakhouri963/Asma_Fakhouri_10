<?php

namespace Modules\Registrations\Observers;

use Modules\Registrations\Models\Registration;

/**
 * Writes the polymorphic audit log (Core audit_logs) automatically
 * on creation and on every status change.
 */
class RegistrationObserver
{
    public function created(Registration $registration): void
    {
        $registration->writeAudit('registration_created', null, [
            'status' => $registration->status->value,
        ]);
    }

    public function updated(Registration $registration): void
    {
        if (! $registration->wasChanged('status')) {
            return;
        }

        $original = $registration->getOriginal('status');

        $registration->writeAudit('registration_status_changed',
            ['status' => $original instanceof \BackedEnum ? $original->value : $original],
            ['status' => $registration->status->value],
        );
    }
}
