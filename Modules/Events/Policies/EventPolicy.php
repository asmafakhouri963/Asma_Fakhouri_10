<?php

namespace Modules\Events\Policies;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Modules\Events\Models\Event;

/**
 * Every rule goes through the "organize-community" gate (Core), which asks
 * the CommunityDirectory contract. The @organizer directive uses the same
 * contract, so the UI and the authorization always agree.
 */
class EventPolicy
{
    public function update(User $user, Event $event): bool
    {
        return Gate::forUser($user)->allows('organize-community', $event->community_id);
    }

    public function publish(User $user, Event $event): bool
    {
        return $this->update($user, $event);
    }

    public function cancel(User $user, Event $event): bool
    {
        return $this->update($user, $event);
    }
}
