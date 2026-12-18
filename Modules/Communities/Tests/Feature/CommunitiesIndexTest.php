<?php

namespace Modules\Communities\Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Communities\Models\Community;
use Tests\TestCase;

class CommunitiesIndexTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_lists_communities_with_their_member_count(): void
    {
        $community = Community::factory()->withMember()->create(['name' => 'نادي التصوير']);

        $this->get(route('communities.index'))
            ->assertOk()
            ->assertSee('نادي التصوير')
            ->assertSee('1 عضو');
    }
}
