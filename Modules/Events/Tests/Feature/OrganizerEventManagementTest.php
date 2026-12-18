<?php

namespace Modules\Events\Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Event as EventBus;
use Illuminate\Support\Facades\Storage;
use Modules\Communities\Models\Community;
use Modules\Events\Enums\EventStatus;
use Modules\Events\Events\EventCancelled;
use Modules\Events\Models\Category;
use Modules\Events\Models\Event;
use Tests\TestCase;

class OrganizerEventManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $organizer;

    private Community $community;

    protected function setUp(): void
    {
        parent::setUp();

        $this->organizer = User::factory()->create();
        $this->community = Community::factory()->withOrganizer($this->organizer)->create();
    }

    private function payload(array $overrides = []): array
    {
        $start = now()->addDays(3)->setTime(18, 0);

        return array_merge([
            'title' => 'ورشة اختبارات Laravel',
            'description' => 'ورشة عملية عن كتابة الاختبارات للموديولات.',
            'category_id' => Category::factory()->create()->id,
            'type' => 'in_person',
            'city' => 'دمشق',
            'venue' => 'المركز الثقافي',
            'starts_at' => $start->format('Y-m-d\TH:i'),
            'ends_at' => $start->copy()->addHours(2)->format('Y-m-d\TH:i'),
            'capacity' => 30,
            'publish' => '1',
        ], $overrides);
    }

    public function test_an_organizer_creates_an_event_with_a_cover_stored_under_a_random_name(): void
    {
        Storage::fake('covers');

        $this->actingAs($this->organizer)
            ->post(route('organizer.events.store', $this->community->id), $this->payload([
                'cover' => UploadedFile::fake()->image('my cover.jpg', 800, 400)->size(500),
            ]))
            ->assertRedirect(route('organizer.events.index', $this->community->id));

        $event = Event::query()->with('cover')->firstOrFail();

        $this->assertSame(EventStatus::Published, $event->status);
        $this->assertNotEmpty($event->slug);
        $this->assertNotSame('my cover.jpg', $event->cover->path);
        Storage::disk('covers')->assertExists($event->cover->path);
    }

    public function test_a_non_image_cover_is_rejected(): void
    {
        Storage::fake('covers');

        $this->actingAs($this->organizer)
            ->post(route('organizer.events.store', $this->community->id), $this->payload([
                'cover' => UploadedFile::fake()->create('cover.pdf', 100, 'application/pdf'),
            ]))
            ->assertSessionHasErrors('cover');

        $this->assertDatabaseCount('events', 0);
    }

    public function test_a_cover_bigger_than_two_megabytes_is_rejected(): void
    {
        Storage::fake('covers');

        $this->actingAs($this->organizer)
            ->post(route('organizer.events.store', $this->community->id), $this->payload([
                'cover' => UploadedFile::fake()->image('big.jpg', 1200, 600)->size(3000),
            ]))
            ->assertSessionHasErrors(['cover' => 'حجم صورة الغلاف يجب ألا يتجاوز 2 ميغابايت.']);
    }

    public function test_online_events_require_a_link(): void
    {
        $this->actingAs($this->organizer)
            ->post(route('organizer.events.store', $this->community->id), $this->payload(['type' => 'online', 'online_url' => '']))
            ->assertSessionHasErrors(['online_url' => 'رابط الجلسة مطلوب للفعاليات الأونلاين.']);
    }

    public function test_a_member_gets_403_on_the_organizer_dashboard(): void
    {
        $member = User::factory()->create();
        $this->community->members()->attach($member->id, ['role' => 'member', 'joined_at' => now()]);

        $this->actingAs($member)
            ->get(route('organizer.events.index', $this->community->id))
            ->assertForbidden();
    }

    public function test_an_organizer_cannot_edit_another_communitys_event(): void
    {
        $foreignEvent = Event::factory()->create(); // belongs to another community

        $this->actingAs($this->organizer)
            ->get(route('organizer.events.edit', $foreignEvent->id))
            ->assertForbidden();
    }

    public function test_the_capacity_cannot_go_below_taken_seats(): void
    {
        $event = Event::factory()->capacity(10, 6)->create(['community_id' => $this->community->id]);

        $this->actingAs($this->organizer)
            ->put(route('organizer.events.update', $event->id), $this->payload(['capacity' => 5]))
            ->assertSessionHasErrors('capacity');
    }

    public function test_cancelling_an_event_fires_event_cancelled(): void
    {
        EventBus::fake([EventCancelled::class]);
        $event = Event::factory()->create(['community_id' => $this->community->id]);

        $this->actingAs($this->organizer)
            ->patch(route('organizer.events.cancel', $event->id))
            ->assertRedirect();

        $this->assertSame(EventStatus::Cancelled, $event->fresh()->status);
        EventBus::assertDispatched(EventCancelled::class, fn (EventCancelled $e) => $e->eventId === $event->id);
    }

    public function test_an_organizer_can_publish_a_draft(): void
    {
        $event = Event::factory()->draft()->create(['community_id' => $this->community->id]);

        $this->actingAs($this->organizer)
            ->patch(route('organizer.events.publish', $event->id))
            ->assertRedirect();

        $this->assertSame(EventStatus::Published, Event::withDrafts()->find($event->id)->status);
    }
}
