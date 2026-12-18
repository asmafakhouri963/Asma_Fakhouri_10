<?php

namespace Modules\Communities\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Communities\Database\Factories\CommunityFactory;
use Modules\Communities\Enums\MemberRole;
use Modules\Core\Models\Concerns\HasComments;
use Modules\Core\Models\Concerns\HasMedia;

class Community extends Model
{
    use HasComments, HasFactory, HasMedia, SoftDeletes;

    protected $fillable = [
        'name',
        'city',
        'description',
    ];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function members(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'community_members')
            ->using(CommunityMember::class)
            ->withPivot(['id', 'role', 'joined_at']);
    }

    public function organizers(): BelongsToMany
    {
        return $this->members()->wherePivot('role', MemberRole::Organizer->value);
    }

    public function scopeOrganizedBy(Builder $query, int $userId): Builder
    {
        return $query->whereHas('members', fn (Builder $q) => $q
            ->where('users.id', $userId)
            ->where('community_members.role', MemberRole::Organizer->value));
    }

    protected static function newFactory(): CommunityFactory
    {
        return CommunityFactory::new();
    }
}
