<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use RuntimeException;

/**
 * Discovers modules in /Modules (each one has a module.json) and registers
 * the service provider of every enabled module.
 *
 * This is the only place in /app that knows modules exist.
 */
class ModuleServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $modules = $this->discover();

        foreach ($modules as $name => $manifest) {
            if (! $this->isEnabled($name)) {
                continue;
            }

            foreach ($manifest['requires'] ?? [] as $dependency) {
                if (! $this->isEnabled($dependency)) {
                    throw new RuntimeException(
                        "Module [{$name}] requires module [{$dependency}], which is disabled."
                    );
                }
            }

            $this->app->register($manifest['provider']);
        }
    }

    /**
     * @return array<string, array{name: string, provider: class-string, requires?: array<int, string>, priority?: int}>
     */
    private function discover(): array
    {
        $modules = [];

        foreach (glob(config('modules.path').'/*/module.json') ?: [] as $file) {
            $manifest = json_decode((string) file_get_contents($file), true, flags: JSON_THROW_ON_ERROR);
            $modules[$manifest['name']] = $manifest;
        }

        // Lower priority loads first (Core = 0).
        uasort($modules, fn (array $a, array $b) => ($a['priority'] ?? 50) <=> ($b['priority'] ?? 50));

        return $modules;
    }

    private function isEnabled(string $module): bool
    {
        return (bool) config("modules.enabled.{$module}", false);
    }
}
