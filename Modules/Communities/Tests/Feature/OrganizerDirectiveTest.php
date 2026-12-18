<?php

namespace Modules\Communities\Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Communities\Models\Community;
use Tests\TestCase;

class OrganizerDirectiveTest extends TestCase
{
    use RefreshDatabase;

    private const TEMPLATE = '@organizer($community)<button>تعديل الفعالية</button>@else<span>زائر</span>@endorganizer';

    public function test_it_shows_the_content_to_an_organizer_of_the_community(): void
    {
        $organizer = User::factory()->create();
        $community = Community::factory()->withOrganizer($organizer)->create();

        $this->actingAs($organizer)
            ->blade(self::TEMPLATE, ['community' => $community])
            ->assertSee('تعديل الفعالية');
    }

    public function test_it_hides_the_content_from_a_regular_member(): void
    {
        $member = User::factory()->create();
        $community = Community::factory()->withMember($member)->create();

        $this->actingAs($member)
            ->blade(self::TEMPLATE, ['community' => $community])
            ->assertDontSee('تعديل الفعالية')
            ->assertSee('زائر');
    }

    public function test_member_directive_accepts_a_community_id(): void
    {
        $member = User::factory()->create();
        $community = Community::factory()->withMember($member)->create();

        $this->actingAs($member)
            ->blade('@member($id) عضو @endmember', ['id' => $community->id])
            ->assertSee('عضو');
    }
}
