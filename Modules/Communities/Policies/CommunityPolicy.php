<?php

namespace Modules\Communities\Policies;

use App\Models\User;
use Modules\Communities\Models\Community;
use Modules\Core\Contracts\CommunityDirectory;

class CommunityPolicy
{
    public function __construct(private CommunityDirectory $directory) {}

    public function join(User $user, Community $community): bool
    {
        return ! $this->directory->isMember($user->id, $community->id);
    }

    public function manage(User $user, Community $community): bool
    {
        return $this->directory->isOrganizer($user->id, $community->id);
    }
}
