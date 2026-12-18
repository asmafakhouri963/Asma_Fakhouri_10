<?php

namespace Modules\Events\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\View;
use Modules\Core\Contracts\EventCatalog;
use Modules\Core\Support\BaseModuleServiceProvider;
use Modules\Core\Support\ViewSlots;
use Modules\Events\Console\FinalizeEventsCommand;
use Modules\Events\Models\Event;
use Modules\Events\Observers\EventObserver;
use Modules\Events\Policies\EventPolicy;
use Modules\Events\Services\EloquentEventCatalog;
use Modules\Events\View\Composers\CommunityEventsComposer;

class EventsServiceProvider extends BaseModuleServiceProvider
{
    protected string $module = 'Events';

    protected array $commands = [
        FinalizeEventsCommand::class,
    ];

    public function register(): void
    {
        // The contract the Registrations module uses. Swap the implementation here only.
        $this->app->bind(EventCatalog::class, EloquentEventCatalog::class);
    }

    protected function bootModule(): void
    {
        Relation::morphMap(['event' => Event::class]);

        Event::observe(EventObserver::class);
        Gate::policy(Event::class, EventPolicy::class);

        // Organizer routes must also find drafts.
        Route::bind('managedEvent', fn (string $id) => Event::withDrafts()->findOrFail((int) $id));

        RateLimiter::for('organizer-actions', function (Request $request) {
            return Limit::perMinute(30)->by($request->user()?->id ?: $request->ip());
        });

        $slots = $this->app->make(ViewSlots::class);
        $slots->register('nav.links', 'events::partials.nav', 10);
        $slots->register('community.show.main', 'events::partials.community-events');
        $slots->register('community.organizer-actions', 'events::partials.manage-link');

        View::composer('events::partials.community-events', CommunityEventsComposer::class);
    }

    protected function schedule(Schedule $schedule): void
    {
        $schedule->command('events:finalize')
            ->everyFifteenMinutes()
            ->withoutOverlapping();
    }
}
