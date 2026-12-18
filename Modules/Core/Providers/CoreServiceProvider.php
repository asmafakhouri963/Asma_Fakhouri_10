<?php

namespace Modules\Core\Providers;

use App\Models\User;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Routing\Router;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Modules\Core\Contracts\CommunityDirectory;
use Modules\Core\Http\Middleware\SecurityHeaders;
use Modules\Core\Support\BladeDirectives;
use Modules\Core\Support\BaseModuleServiceProvider;
use Modules\Core\Support\ViewSlots;
use Modules\Core\View\Components\ExtensionSlot;
use Modules\Core\View\Components\StatusBadge;

class CoreServiceProvider extends BaseModuleServiceProvider
{
    protected string $module = 'Core';

    public function register(): void
    {
        $this->app->singleton(ViewSlots::class);
    }

    protected function bootModule(): void
    {
        // Shared components are used without a prefix: <x-alert>, <x-layouts.app>, <x-status-badge>.
        Blade::anonymousComponentPath($this->modulePath('Resources/views/components'));
        Blade::component('status-badge', StatusBadge::class);
        Blade::component('extension-slot', ExtensionSlot::class);

        BladeDirectives::register();
        Paginator::useBootstrapFive(); // plain <ul class="pagination"> markup styled in public/css/app.css

        /** @var Router $router */
        $router = $this->app['router'];
        $router->pushMiddlewareToGroup('web', SecurityHeaders::class);
        $router->pushMiddlewareToGroup('api', SecurityHeaders::class);

        // Every polymorphic type must be in the morph map (modules add their own aliases).
        Relation::enforceMorphMap(['user' => User::class]);

        // One gate used by every module's policies and by the @organizer directive.
        Gate::define('organize-community', function (User $user, int|string $communityId): bool {
            return app(CommunityDirectory::class)->isOrganizer($user->id, (int) $communityId);
        });

        $this->rateLimiters();
    }

    private function rateLimiters(): void
    {
        RateLimiter::for('login', function (Request $request) {
            return Limit::perMinute(5)->by(strtolower((string) $request->input('email')).'|'.$request->ip());
        });

        RateLimiter::for('register', function (Request $request) {
            return Limit::perMinute(3)->by($request->ip());
        });

        RateLimiter::for('comments', function (Request $request) {
            return Limit::perMinute(10)->by($request->user()?->id ?: $request->ip());
        });
    }
}
