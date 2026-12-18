<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Laravel\Horizon\HorizonApplicationServiceProvider;

class HorizonServiceProvider extends HorizonApplicationServiceProvider
{
    /**
     * Only allow-listed emails can open /horizon outside the local environment.
     */
    protected function gate(): void
    {
        Gate::define('viewHorizon', function ($user = null) {
            $allowed = array_filter(explode(',', (string) env('HORIZON_ALLOWED_EMAILS', '')));

            return $user !== null && in_array($user->email, $allowed, true);
        });
    }
}
