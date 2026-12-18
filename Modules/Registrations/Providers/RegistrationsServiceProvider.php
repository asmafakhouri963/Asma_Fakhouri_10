<?php

namespace Modules\Registrations\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Event as EventBus;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Modules\Core\Support\BaseModuleServiceProvider;
use Modules\Core\Support\ViewSlots;
use Modules\Events\Events\EventCancelled;
use Modules\Events\Events\EventEnded;
use Modules\Registrations\Console\SendRemindersCommand;
use Modules\Registrations\Listeners\CancelRegistrationsOfCancelledEvent;
use Modules\Registrations\Listeners\MarkAbsentees;
use Modules\Registrations\Models\Registration;
use Modules\Registrations\Observers\RegistrationObserver;
use Modules\Registrations\Policies\RegistrationPolicy;
use Modules\Registrations\View\Composers\RsvpPanelComposer;

class RegistrationsServiceProvider extends BaseModuleServiceProvider
{
    protected string $module = 'Registrations';

    protected array $commands = [
        SendRemindersCommand::class,
    ];

    protected function bootModule(): void
    {
        Relation::morphMap(['registration' => Registration::class]);

        Registration::observe(RegistrationObserver::class);
        Gate::policy(Registration::class, RegistrationPolicy::class);

        // Reactions to the Events module's domain events (synchronous).
        EventBus::listen(EventCancelled::class, CancelRegistrationsOfCancelledEvent::class);
        EventBus::listen(EventEnded::class, MarkAbsentees::class);

        RateLimiter::for('rsvp', function (Request $request) {
            return Limit::perMinute(10)->by($request->user()?->id ?: $request->ip());
        });

        $slots = $this->app->make(ViewSlots::class);
        $slots->register('nav.links', 'registrations::partials.nav', 30);
        $slots->register('event.show.sidebar', 'registrations::partials.rsvp-panel');
        $slots->register('organizer.event.actions', 'registrations::partials.organizer-event-actions');

        View::composer('registrations::partials.rsvp-panel', RsvpPanelComposer::class);
    }

    protected function schedule(Schedule $schedule): void
    {
        $schedule->command('registrations:remind')
            ->hourly()
            ->withoutOverlapping();
    }
}
