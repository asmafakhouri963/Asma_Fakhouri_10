<?php

namespace Modules\Core\Models\Concerns;

use Illuminate\Database\Eloquent\Relations\MorphMany;
use Modules\Core\Models\AuditLog;

trait HasAuditLogs
{
    public function auditLogs(): MorphMany
    {
        return $this->morphMany(AuditLog::class, 'auditable');
    }

    /**
     * @param  array<string, mixed>|null  $old
     * @param  array<string, mixed>|null  $new
     */
    public function writeAudit(string $action, ?array $old = null, ?array $new = null): AuditLog
    {
        $log = new AuditLog([
            'action' => $action,
            'old_values' => $old,
            'new_values' => $new,
            'ip_address' => app()->runningInConsole() ? null : request()->ip(),
        ]);
        $log->user_id = auth()->id();

        return $this->auditLogs()->save($log);
    }
}
