<?php

namespace Modules\Core\Support;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

/**
 * Abstract base class that every module's provider extends.
 * (Not to be confused with App\Providers\ModuleServiceProvider, the loader
 * that decides WHICH module providers are registered.)
 *
 * A module only declares its name. This class registers, from the module's
 * own folder: web routes, API routes (prefix api/v1), views under the
 * "{alias}::" namespace, class-based Blade components under "x-{alias}::",
 * migrations, commands and schedules.
 */
abstract class BaseModuleServiceProvider extends ServiceProvider
{
    /** Folder name inside /Modules, e.g. "Events". */
    protected string $module;

    /** @var array<int, class-string> Artisan commands of the module. */
    protected array $commands = [];

    public function boot(): void
    {
        $this->loadRoutes();
        $this->loadViewsFrom($this->modulePath('Resources/views'), $this->alias());
        Blade::componentNamespace("Modules\\{$this->module}\\View\\Components", $this->alias());
        $this->loadMigrationsFrom($this->modulePath('Database/Migrations'));

        if ($this->app->runningInConsole()) {
            $this->commands($this->commands);
        }

        $this->callAfterResolving(Schedule::class, fn (Schedule $schedule) => $this->schedule($schedule));

        $this->bootModule();
    }

    /** Module specific boot logic (policies, listeners, observers...). */
    protected function bootModule(): void
    {
        //
    }

    /** Module specific scheduled commands. */
    protected function schedule(Schedule $schedule): void
    {
        //
    }

    protected function alias(): string
    {
        return strtolower($this->module);
    }

    protected function modulePath(string $path = ''): string
    {
        return base_path("Modules/{$this->module}".($path !== '' ? "/{$path}" : ''));
    }

    private function loadRoutes(): void
    {
        if ($this->app->routesAreCached()) {
            return;
        }

        if (file_exists($web = $this->modulePath('Routes/web.php'))) {
            Route::middleware('web')->group($web);
        }

        if (file_exists($api = $this->modulePath('Routes/api.php'))) {
            Route::middleware('api')->prefix('api/v1')->name('api.v1.')->group($api);
        }
    }
}
