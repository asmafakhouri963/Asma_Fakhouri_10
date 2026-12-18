<?php

namespace Modules\Core\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;
use Modules\Core\Contracts\HasBadge;

/**
 * <x-status-badge :status="$event->status" />
 *
 * Works with any enum that implements HasBadge (EventStatus,
 * RegistrationStatus, MemberRole, EventType...). The enum decides the
 * Arabic label and the color; the view only prints them.
 */
class StatusBadge extends Component
{
    public string $label;

    public string $color;

    public function __construct(public HasBadge $status)
    {
        $this->label = $status->label();
        $this->color = $status->color();
    }

    public function render(): View
    {
        return view('core::components.status-badge');
    }
}
