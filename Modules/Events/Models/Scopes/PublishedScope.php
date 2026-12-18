<?php

namespace Modules\Events\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;
use Modules\Events\Enums\EventStatus;

/**
 * Global scope: drafts are never visible outside the organizer dashboard.
 * Organizer queries use Event::withDrafts().
 */
class PublishedScope implements Scope
{
    public function apply(Builder $builder, Model $model): void
    {
        $builder->where($model->qualifyColumn('status'), '!=', EventStatus::Draft->value);
    }
}
