<?php

namespace Modules\Communities\Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use Modules\Communities\Enums\MemberRole;
use Modules\Communities\Models\Community;

/**
 * @extends Factory<Community>
 */
class CommunityFactory extends Factory
{
    protected $model = Community::class;

    public function definition(): array
    {
        $name = fake()->unique()->words(3, true);

        return [
            'name' => $name,
            'slug' => Str::slug($name).'-'.Str::lower(Str::random(5)),
            'city' => fake()->randomElement(['دمشق', 'حلب', 'حمص', 'اللاذقية']),
            'description' => fake()->paragraph(),
        ];
    }

    public function withOrganizer(?User $user = null): static
    {
        return $this->withMember($user, MemberRole::Organizer);
    }

    public function withMember(?User $user = null, MemberRole $role = MemberRole::Member): static
    {
        return $this->afterCreating(function (Community $community) use ($user, $role) {
            $community->members()->attach($user ?? User::factory()->create(), [
                'role' => $role->value,
                'joined_at' => now(),
            ]);
        });
    }
}
