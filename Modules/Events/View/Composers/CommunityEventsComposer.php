<?php

namespace Modules\Events\View\Composers;

use Illuminate\View\View;
use Modules\Events\Services\EventListingService;

/**
 * Gives data to the partial the Events module adds to the community page,
 * so the partial has no queries and the Communities module knows nothing.
 */
class CommunityEventsComposer
{
    public function __construct(private EventListingService $listing) {}

    public function compose(View $view): void
    {
        $view->with('events', $this->listing->upcomingForCommunity((int) $view->getData()['communityId']));
    }
}
