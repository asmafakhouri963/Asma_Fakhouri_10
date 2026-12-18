<?php

namespace Modules\Communities\Services;

use Illuminate\Support\Facades\DB;
use Modules\Communities\Enums\MemberRole;
use Modules\Communities\Models\Community;
use Modules\Core\Contracts\CommunityDirectory;
use Modules\Core\DTO\CommunitySummary;

/**
 * The Communities module's implementation of the CommunityDirectory contract.
 * Bound in CommunitiesServiceProvider::register().
 */
class EloquentCommunityDirectory implements CommunityDirectory
{
    public function find(int $communityId): ?CommunitySummary
    {
        $community = Community::query()->find($communityId, ['id', 'name', 'slug']);

        return $community
            ? new CommunitySummary($community->id, $community->name, $community->slug)
            : null;
    }

    public function summaries(array $communityIds): array
    {
        if ($communityIds === []) {
            return [];
        }

        return Community::query()
            ->whereIn('id', array_unique($communityIds))
            ->get(['id', 'name', 'slug'])
            ->mapWithKeys(fn (Community $c) => [$c->id => new CommunitySummary($c->id, $c->name, $c->slug)])
            ->all();
    }

    public function isOrganizer(int $userId, int $communityId): bool
    {
        return $this->membership($userId, $communityId)
            ->where('role', MemberRole::Organizer->value)
            ->exists();
    }

    public function isMember(int $userId, int $communityId): bool
    {
        // Organizers are members too.
        return $this->membership($userId, $communityId)->exists();
    }

    private function membership(int $userId, int $communityId)
    {
        return DB::table('community_members')
            ->where('user_id', $userId)
            ->where('community_id', $communityId);
    }
}
