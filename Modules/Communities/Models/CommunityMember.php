<?php

namespace Modules\Communities\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;
use Modules\Communities\Enums\MemberRole;

class CommunityMember extends Pivot
{
    protected $table = 'community_members';

    public $incrementing = true;

    public $timestamps = false;

    protected function casts(): array
    {
        return [
            'role' => MemberRole::class,
            'joined_at' => 'datetime',
        ];
    }
}
