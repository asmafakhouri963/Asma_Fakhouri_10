<?php

namespace Modules\Communities\Providers;

use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Facades\Gate;
use Modules\Communities\Models\Community;
use Modules\Communities\Policies\CommunityPolicy;
use Modules\Communities\Services\EloquentCommunityDirectory;
use Modules\Core\Contracts\CommunityDirectory;
use Modules\Core\Support\BaseModuleServiceProvider;
use Modules\Core\Support\ViewSlots;

class CommunitiesServiceProvider extends BaseModuleServiceProvider
{
    protected string $module = 'Communities';

    public function register(): void
    {
        // The contract other modules use. Swap the implementation here only.
        $this->app->bind(CommunityDirectory::class, EloquentCommunityDirectory::class);
    }

    protected function bootModule(): void
    {
        Relation::morphMap(['community' => Community::class]);

        Gate::policy(Community::class, CommunityPolicy::class);

        app(ViewSlots::class)->register('nav.links', 'communities::partials.nav', 20);
    }
}
