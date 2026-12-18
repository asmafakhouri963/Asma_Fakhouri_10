<?php

namespace Modules\Registrations\Tests\Unit;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event as EventBus;
use Mockery;
use Modules\Core\Contracts\CommunityDirectory;
use Modules\Core\Contracts\EventCatalog;
use Modules\Events\Models\Event;
use Modules\Registrations\Enums\RegistrationStatus;
use Modules\Registrations\Events\RegistrationConfirmed;
use Modules\Registrations\Exceptions\RegistrationException;
use Modules\Registrations\Services\RegistrationService;
use Modules\Registrations\Tests\Fakes\FakeEventCatalog;
use Tests\TestCase;

/**
 * RegistrationService with a FAKE EventCatalog and a MOCKED CommunityDirectory:
 * no Events or Communities implementation is used.
 */
class RegistrationServiceTest extends TestCase
{
    use RefreshDatabase;

    private FakeEventCatalog $catalog;

    private int $eventId;

    protected function setUp(): void
    {
        parent::setUp();

        // A real row only to satisfy the foreign key; its data comes from the fake.
        $this->eventId = Event::factory()->create()->id;

        $this->catalog = new FakeEventCatalog;
        $this->app->instance(EventCatalog::class, $this->catalog);
    }

    public function test_it_confirms_when_a_seat_is_free_and_updates_seats(): void
    {
        EventBus::fake([RegistrationConfirmed::class]);
        $this->catalog->add($this->eventId, capacity: 2);

        $registration = $this->app->make(RegistrationService::class)->register(User::factory()->create(), $this->eventId);

        $this->assertSame(RegistrationStatus::Confirmed, $registration->status);
        $this->assertSame(8, strlen($registration->check_in_code));
        $this->assertSame(1, $this->catalog->seatUpdates[$this->eventId]);
        EventBus::assertDispatched(RegistrationConfirmed::class);
    }

    public function test_it_waitlists_in_order_when_full(): void
    {
        $this->catalog->add($this->eventId, capacity: 1, seatsTaken: 1);
        $service = $this->app->make(RegistrationService::class);

        $first = $service->register(User::factory()->create(), $this->eventId);
        $second = $service->register(User::factory()->create(), $this->eventId);

        $this->assertSame(RegistrationStatus::Waitlisted, $first->status);
        $this->assertSame(1, $first->waitlist_position);
        $this->assertSame(2, $second->waitlist_position);
        $this->assertNull($first->check_in_code);
    }

    public function test_it_refuses_a_closed_event(): void
    {
        $this->catalog->add($this->eventId, capacity: 5, open: false);

        $this->expectException(RegistrationException::class);

        $this->app->make(RegistrationService::class)->register(User::factory()->create(), $this->eventId);
    }

    public function test_members_only_asks_the_community_directory(): void
    {
        $this->catalog->add($this->eventId, capacity: 5, membersOnly: true);
        $directory = Mockery::mock(CommunityDirectory::class);
        $directory->shouldReceive('isMember')->once()->andReturnFalse();
        $this->app->instance(CommunityDirectory::class, $directory);

        $this->expectExceptionMessage('هذه الفعالية لأعضاء المجتمع فقط. انضم للمجتمع أولاً.');

        $this->app->make(RegistrationService::class)->register(User::factory()->create(), $this->eventId);
    }
}
