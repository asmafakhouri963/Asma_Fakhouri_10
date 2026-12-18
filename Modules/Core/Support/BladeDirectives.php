<?php

namespace Modules\Core\Support;

use Illuminate\Support\Facades\Blade;
use Modules\Core\Contracts\CommunityDirectory;

/**
 * Custom Blade directives.
 *
 * A normal directive (Blade::directive) returns PHP *source code* as a string.
 * Blade compiles each view once and caches the compiled PHP, so the directive
 * must output code that runs on every render. Returning a ready value would
 * freeze that value for every user and every request.
 *
 * A conditional directive (Blade::if) registers a closure that runs on every
 * render and returns true/false. It also gives @else and @endname for free.
 */
class BladeDirectives
{
    public static function register(): void
    {
        // @datetime($event->starts_at) or @datetime($date, 'date')
        Blade::directive('datetime', function (string $expression): string {
            return "<?php echo e(\\Modules\\Core\\Support\\DateFormatter::format({$expression})); ?>";
        });

        // @seats($event): "باقي 5 مقاعد" / "ممتلئة"
        Blade::directive('seats', function (string $expression): string {
            return "<?php echo e(\\Modules\\Core\\Support\\SeatsFormatter::label({$expression})); ?>";
        });

        // @organizer($community) ... @else ... @endorganizer
        Blade::if('organizer', function (mixed $community): bool {
            $userId = auth()->id();

            return $userId !== null
                && app(CommunityDirectory::class)->isOrganizer($userId, self::communityId($community));
        });

        // @member($community) ... @endmember
        Blade::if('member', function (mixed $community): bool {
            $userId = auth()->id();

            return $userId !== null
                && app(CommunityDirectory::class)->isMember($userId, self::communityId($community));
        });
    }

    private static function communityId(mixed $community): int
    {
        return is_object($community) ? (int) $community->id : (int) $community;
    }
}
