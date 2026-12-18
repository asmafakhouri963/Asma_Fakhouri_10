<?php

namespace Modules\Registrations\View\Composers;

use Illuminate\View\View;
use Modules\Registrations\Services\RegistrationQueryService;

class RsvpPanelComposer
{
    public function __construct(private RegistrationQueryService $queries) {}

    public function compose(View $view): void
    {
        $view->with($this->queries->panel(auth()->user(), (int) $view->getData()['eventId']));
    }
}
