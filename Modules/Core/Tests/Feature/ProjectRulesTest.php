<?php

namespace Modules\Core\Tests\Feature;

use Illuminate\Support\Facades\File;
use Tests\TestCase;

/**
 * Guards against the two problems found in the week 9 review and the
 * XSS problem from the task description.
 */
class ProjectRulesTest extends TestCase
{
    public function test_no_view_uses_unescaped_output(): void
    {
        $offenders = collect(File::allFiles(base_path('Modules')))
            ->filter(fn ($file) => str_ends_with($file->getFilename(), '.blade.php'))
            ->filter(fn ($file) => str_contains($file->getContents(), '{!!'))
            ->map(fn ($file) => $file->getRelativePathname())
            ->values()
            ->all();

        $this->assertSame([], $offenders, 'These views use {!! !!}: '.implode(', ', $offenders));
    }

    public function test_the_covers_disk_is_really_defined_in_the_config(): void
    {
        // Storage::fake('covers') would create the disk itself and hide a missing config.
        $disk = config('filesystems.disks.covers');

        $this->assertIsArray($disk);
        $this->assertSame('local', $disk['driver']);
        $this->assertSame(storage_path('app/public/covers'), $disk['root']);
    }

    public function test_every_module_provider_is_loaded(): void
    {
        foreach (['Core', 'Communities', 'Events', 'Registrations', 'Notifications'] as $module) {
            $this->assertTrue(
                $this->app->providerIsLoaded("Modules\\{$module}\\Providers\\{$module}ServiceProvider"),
                "{$module} provider is not loaded"
            );
        }
    }
}
