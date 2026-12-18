<?php

namespace Modules\Registrations\Policies;

use App\Models\User;
use Modules\Registrations\Models\Registration;

class RegistrationPolicy
{
    public function cancel(User $user, Registration $registration): bool
    {
        return $registration->user_id === $user->id;
    }
}
