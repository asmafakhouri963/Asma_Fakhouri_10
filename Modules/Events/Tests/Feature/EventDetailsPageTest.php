<?php

namespace Modules\Events\Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Events\Models\Event;
use Tests\TestCase;

class EventDetailsPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_shows_the_event_with_seats_and_rsvp_panel(): void
    {
        $event = Event::factory()->capacity(10, 4)->create();

        $this->actingAs(User::factory()->create())
            ->get(route('events.show', $event))
            ->assertOk()
            ->assertSee($event->title)
            ->assertSee('باقي 6 مقاعد')
            ->assertSee('سجّل حضورك'); // RSVP panel from the Registrations module
    }

    public function test_a_script_in_the_description_is_escaped(): void
    {
        $event = Event::factory()->create(['description' => '<script>alert("xss")</script> وصف']);

        $this->get(route('events.show', $event))
            ->assertOk()
            ->assertDontSee('<script>alert("xss")</script>', false)
            ->assertSee('&lt;script&gt;', false);
    }

    public function test_a_draft_is_not_visible(): void
    {
        $event = Event::factory()->draft()->create();

        $this->get(route('events.show', $event))->assertNotFound();
    }

    public function test_a_member_can_comment_on_an_event(): void
    {
        $user = User::factory()->create();
        $event = Event::factory()->create();

        $this->actingAs($user)
            ->post(route('comments.store', ['type' => 'event', 'id' => $event->id]), ['body' => 'متحمس جداً!'])
            ->assertRedirect();

        $this->assertDatabaseHas('comments', [
            'commentable_type' => 'event',
            'commentable_id' => $event->id,
            'user_id' => $user->id,
        ]);
    }
}
