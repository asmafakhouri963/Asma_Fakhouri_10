<?php

namespace Modules\Communities\Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Communities\Models\Community;
use Modules\Events\Models\Event;
use Tests\TestCase;

class CommunityPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_page_shows_members_and_upcoming_events(): void
    {
        $member = User::factory()->create(['name' => 'ليلى']);
        $community = Community::factory()->withMember($member)->create();
        Event::factory()->create(['community_id' => $community->id, 'title' => 'لقاء القراءة الشهري']);

        $this->get(route('communities.show', $community))
            ->assertOk()
            ->assertSee($community->name)
            ->assertSee('ليلى')
            ->assertSee('لقاء القراءة الشهري'); // section added by the Events module
    }

    public function test_a_user_can_join_a_community(): void
    {
        $user = User::factory()->create();
        $community = Community::factory()->create();

        $this->actingAs($user)
            ->post(route('communities.join', $community))
            ->assertRedirect(route('communities.show', $community));

        $this->assertDatabaseHas('community_members', [
            'community_id' => $community->id,
            'user_id' => $user->id,
            'role' => 'member',
        ]);
    }

    public function test_a_member_cannot_join_twice(): void
    {
        $user = User::factory()->create();
        $community = Community::factory()->withMember($user)->create();

        $this->actingAs($user)->post(route('communities.join', $community))->assertForbidden();
    }

    public function test_the_organizer_home_lists_only_organized_communities(): void
    {
        $user = User::factory()->create();
        $mine = Community::factory()->withOrganizer($user)->create();
        $other = Community::factory()->withMember($user)->create();

        $this->actingAs($user)->get(route('organizer.home'))
            ->assertOk()
            ->assertSee($mine->name)
            ->assertDontSee($other->name);
    }
}
