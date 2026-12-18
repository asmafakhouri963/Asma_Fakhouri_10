<?php

namespace Modules\Registrations\Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use Modules\Events\Models\Event;
use Modules\Registrations\Enums\RegistrationStatus;
use Modules\Registrations\Models\Registration;

/**
 * @extends Factory<Registration>
 */
class RegistrationFactory extends Factory
{
    protected $model = Registration::class;

    public function definition(): array
    {
        return [
            'event_id' => Event::factory(),
            'user_id' => User::factory(),
            'status' => RegistrationStatus::Confirmed,
            'check_in_code' => Str::upper(Str::random(8)),
        ];
    }

    public function waitlisted(int $position = 1): static
    {
        return $this->state([
            'status' => RegistrationStatus::Waitlisted,
            'waitlist_position' => $position,
            'check_in_code' => null,
        ]);
    }

    public function cancelled(): static
    {
        return $this->state([
            'status' => RegistrationStatus::Cancelled,
            'cancelled_at' => now(),
            'check_in_code' => null,
        ]);
    }
}
