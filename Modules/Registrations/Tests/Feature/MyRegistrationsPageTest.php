<?php

namespace Modules\Registrations\Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Events\Models\Event;
use Modules\Registrations\Models\Registration;
use Tests\TestCase;

class MyRegistrationsPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_lists_only_my_registrations_with_their_codes(): void
    {
        $me = User::factory()->create();
        $mine = Event::factory()->create(['title' => 'فعاليتي']);
        $other = Event::factory()->create(['title' => 'فعالية غيري']);
        Registration::factory()->create(['event_id' => $mine->id, 'user_id' => $me->id, 'check_in_code' => 'MINE0001']);
        Registration::factory()->create(['event_id' => $other->id]);

        $this->actingAs($me)->get(route('registrations.mine'))
            ->assertOk()
            ->assertSee('فعاليتي')
            ->assertSee('MINE0001')
            ->assertDontSee('فعالية غيري');
    }
}
