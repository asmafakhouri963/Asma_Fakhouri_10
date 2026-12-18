<?php

namespace Modules\Core\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;
use Modules\Core\Support\ViewSlots;

/**
 * <x-extension-slot name="event.show.sidebar" :context="['eventId' => $event->id]" />
 *
 * Renders the partials other modules registered for this slot.
 */
class ExtensionSlot extends Component
{
    /** @var array<int, string> */
    public array $views;

    /**
     * @param  array<string, mixed>  $context  variables passed to every partial
     */
    public function __construct(ViewSlots $slots, public string $name, public array $context = [])
    {
        $this->views = $slots->views($name);
    }

    public function shouldRender(): bool
    {
        return $this->views !== [];
    }

    public function render(): View
    {
        return view('core::components.extension-slot');
    }
}
