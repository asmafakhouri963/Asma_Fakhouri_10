<?php

namespace Modules\Core\Support;

/**
 * Extension points for pages.
 *
 * A module can add a partial view to a page owned by another module without
 * the page knowing about it. Examples:
 *  - every module adds its own link to the main navigation ("nav.links"),
 *  - Events adds the "upcoming events" section to the community page,
 *  - Registrations adds the RSVP panel to the event page.
 *
 * If the module that registered a partial is disabled, the section simply
 * disappears. Nothing breaks.
 */
class ViewSlots
{
    /** @var array<string, array<int, array{view: string, order: int}>> */
    private array $slots = [];

    public function register(string $slot, string $view, int $order = 50): void
    {
        $this->slots[$slot][] = ['view' => $view, 'order' => $order];
    }

    /** @return array<int, string> */
    public function views(string $slot): array
    {
        $entries = $this->slots[$slot] ?? [];
        usort($entries, fn (array $a, array $b) => $a['order'] <=> $b['order']);

        return array_column($entries, 'view');
    }
}
