<?php

namespace Modules\Communities\Services;

use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Modules\Communities\Enums\MemberRole;
use Modules\Communities\Models\Community;

class CommunityService
{
    public const CACHE_TTL = 600;

    public function paginate(int $perPage = 12): LengthAwarePaginator
    {
        return Community::query()
            ->withCount('members')
            ->orderBy('name')
            ->paginate($perPage);
    }

    /**
     * Community page data. The community with its members is cached under the
     * tag "community:{id}", which is flushed whenever the members change.
     * Comments are loaded fresh because they change often.
     */
    public function page(Community $community): Community
    {
        $cached = Cache::tags(['communities', self::tag($community->id)])->remember(
            "communities:page:{$community->id}",
            self::CACHE_TTL,
            fn () => $community->load([
                'members' => fn ($q) => $q->orderByPivot('role', 'desc')->orderBy('name'),
            ])->loadCount('members'),
        );

        return $cached->load('comments.user');
    }

    /**
     * @param  array{name: string, city: string, description?: string|null}  $data
     */
    public function create(User $creator, array $data): Community
    {
        return DB::transaction(function () use ($creator, $data) {
            $community = new Community($data);
            $community->slug = $this->uniqueSlug($data['name']);
            $community->save();

            // The creator becomes the first organizer.
            $community->members()->attach($creator->id, [
                'role' => MemberRole::Organizer->value,
                'joined_at' => now(),
            ]);

            return $community;
        });
    }

    public function join(Community $community, User $user): void
    {
        if ($community->members()->whereKey($user->id)->exists()) {
            throw ValidationException::withMessages([
                'community' => 'أنت عضو في هذا المجتمع مسبقاً.',
            ]);
        }

        $community->members()->attach($user->id, [
            'role' => MemberRole::Member->value,
            'joined_at' => now(),
        ]);

        $this->forget($community->id);
    }

    /** @return Collection<int, Community> */
    public function organizedBy(User $user): Collection
    {
        return Community::query()
            ->organizedBy($user->id)
            ->withCount('members')
            ->orderBy('name')
            ->get();
    }

    public function forget(int $communityId): void
    {
        Cache::tags([self::tag($communityId)])->flush();
    }

    public static function tag(int $communityId): string
    {
        return "community:{$communityId}";
    }

    private function uniqueSlug(string $name): string
    {
        $base = Str::slug($name) ?: 'community';

        do {
            $slug = $base.'-'.Str::lower(Str::random(5));
        } while (Community::withTrashed()->where('slug', $slug)->exists());

        return $slug;
    }
}
