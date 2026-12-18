<?php

namespace Modules\Registrations\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Core\Models\Concerns\HasAuditLogs;
use Modules\Registrations\Database\Factories\RegistrationFactory;
use Modules\Registrations\Enums\RegistrationStatus;

/**
 * Nothing is mass assignable: every column is set by RegistrationService,
 * never from request input (status, check-in code, waitlist position...).
 */
class Registration extends Model
{
    use HasAuditLogs, HasFactory;

    protected $fillable = [];

    protected function casts(): array
    {
        return [
            'status' => RegistrationStatus::class,
            'waitlist_position' => 'integer',
            'checked_in_at' => 'immutable_datetime',
            'cancelled_at' => 'immutable_datetime',
            'reminded_at' => 'immutable_datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeForEvent(Builder $query, int $eventId): Builder
    {
        return $query->where('event_id', $eventId);
    }

    public function scopeStatus(Builder $query, RegistrationStatus $status): Builder
    {
        return $query->where('status', $status->value);
    }

    public function scopeWaitlistOrder(Builder $query): Builder
    {
        return $query->status(RegistrationStatus::Waitlisted)->orderBy('waitlist_position');
    }

    protected static function newFactory(): RegistrationFactory
    {
        return RegistrationFactory::new();
    }
}
