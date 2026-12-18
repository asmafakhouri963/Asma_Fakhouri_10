<?php

namespace Modules\Core\Models\Concerns;

use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Modules\Core\Models\Media;

trait HasMedia
{
    public function media(): MorphMany
    {
        return $this->morphMany(Media::class, 'mediable');
    }

    public function cover(): MorphOne
    {
        return $this->morphOne(Media::class, 'mediable')->where('collection', 'cover');
    }
}
