<?php

namespace Modules\Core\Contracts;

use Modules\Core\DTO\CommunitySummary;

/**
 * Read access to communities and memberships for other modules.
 *
 * Implemented by:  Modules\Communities\Services\EloquentCommunityDirectory
 * Bound in:        Modules\Communities\Providers\CommunitiesServiceProvider::register()
 * Used by:         Events (policies), Registrations (members-only events),
 *                  Core (@organizer / @member directives, "organize-community" gate)
 */
interface CommunityDirectory
{
    public function find(int $communityId): ?CommunitySummary;

    /**
     * One query for many communities (avoids N+1 on listing pages).
     *
     * @param  array<int, int>  $communityIds
     * @return array<int, CommunitySummary> keyed by community id
     */
    public function summaries(array $communityIds): array;

    public function isOrganizer(int $userId, int $communityId): bool;

    public function isMember(int $userId, int $communityId): bool;
}
