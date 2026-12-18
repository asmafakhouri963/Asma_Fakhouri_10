<?php

namespace Modules\Notifications\Providers;

use Illuminate\Support\Facades\Event;
use Modules\Core\Support\BaseModuleServiceProvider;
use Modules\Core\Support\ViewSlots;
use Modules\Notifications\Listeners\SendRegistrationNotifications;

/**
 * Leaf module: it only LISTENS. No other module calls it, so when
 * MODULE_NOTIFICATIONS_ENABLED=false this provider is never registered and
 * the business events are simply fired with no listener.
 */
class NotificationsServiceProvider extends BaseModuleServiceProvider
{
    protected string $module = 'Notifications';

    protected function bootModule(): void
    {
        Event::subscribe(SendRegistrationNotifications::class);

        $this->app->make(ViewSlots::class)->register('nav.links', 'notifications::partials.nav', 40);
    }
}
