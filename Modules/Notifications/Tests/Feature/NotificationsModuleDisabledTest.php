<?php

namespace Modules\Notifications\Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Modules\Events\Models\Event;
use Modules\Notifications\Providers\NotificationsServiceProvider;
use Modules\Registrations\Enums\RegistrationStatus;
use Modules\Registrations\Models\Registration;
use Tests\TestCase;

/**
 * Boots the application with MODULE_NOTIFICATIONS_ENABLED=false and proves
 * that the rest of the platform keeps working.
 */
class NotificationsModuleDisabledTest extends TestCase
{
    use RefreshDatabase;

    private const FLAG = 'MODULE_NOTIFICATIONS_ENABLED';

    protected function setUp(): void
    {
        $this->setFlag('false');

        parent::setUp();
    }

    protected function tearDown(): void
    {
        parent::tearDown();

        $this->setFlag('true');
    }

    public function test_the_module_provider_is_not_loaded(): void
    {
        $this->assertFalse($this->app->providerIsLoaded(NotificationsServiceProvider::class));
    }

    public function test_registering_for_an_event_still_works_without_notifications(): void
    {
        Notification::fake();
        $user = User::factory()->create();
        $event = Event::factory()->create();

        $this->actingAs($user)
            ->post(route('registrations.store', $event->id))
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertSame(RegistrationStatus::Confirmed, Registration::first()->status);
        Notification::assertNothingSent();
    }

    public function test_pages_render_without_the_notifications_routes(): void
    {
        $event = Event::factory()->create();

        $this->actingAs(User::factory()->create())
            ->get(route('events.show', $event))
            ->assertOk()
            ->assertDontSee('الإشعارات');

        $this->get('/notifications')->assertNotFound();
    }

    private function setFlag(string $value): void
    {
        putenv(self::FLAG.'='.$value);
        $_ENV[self::FLAG] = $value;
        $_SERVER[self::FLAG] = $value;
    }
}
