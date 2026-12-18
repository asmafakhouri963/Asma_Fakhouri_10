<?php

namespace Modules\Communities\Tests\Unit;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Communities\Models\Community;
use Modules\Communities\Services\EloquentCommunityDirectory;
use Modules\Core\Contracts\CommunityDirectory;
use Tests\TestCase;

class CommunityDirectoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_contract_is_bound_to_the_eloquent_implementation(): void
    {
        $this->assertInstanceOf(EloquentCommunityDirectory::class, $this->app->make(CommunityDirectory::class));
    }

    public function test_an_organizer_is_organizer_and_member(): void
    {
        $user = User::factory()->create();
        $community = Community::factory()->withOrganizer($user)->create();
        $directory = $this->app->make(CommunityDirectory::class);

        $this->assertTrue($directory->isOrganizer($user->id, $community->id));
        $this->assertTrue($directory->isMember($user->id, $community->id));
    }

    public function test_a_member_is_not_an_organizer(): void
    {
        $user = User::factory()->create();
        $community = Community::factory()->withMember($user)->create();

        $this->assertFalse($this->app->make(CommunityDirectory::class)->isOrganizer($user->id, $community->id));
    }

    public function test_roles_are_per_community(): void
    {
        $user = User::factory()->create();
        $a = Community::factory()->withOrganizer($user)->create();
        $b = Community::factory()->withMember($user)->create();
        $directory = $this->app->make(CommunityDirectory::class);

        $this->assertTrue($directory->isOrganizer($user->id, $a->id));
        $this->assertFalse($directory->isOrganizer($user->id, $b->id));
    }
}
