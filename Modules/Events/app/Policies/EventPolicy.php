<?php

namespace Modules\Events\Policies;

use App\Models\User;
use Modules\Events\Models\Event;

class EventPolicy
{
    public function create(User $user, int $communityId): bool
    {
        return $this->isOrganizerOf($user, $communityId);
    }

    public function update(User $user, Event $event): bool
    {
        return $this->isOrganizerOf($user, $event->community_id);
    }

    public function delete(User $user, Event $event): bool
    {
        return $this->isOrganizerOf($user, $event->community_id);
    }

    private function isOrganizerOf(User $user, int $communityId): bool
    {
        return \Modules\Communities\Models\CommunityMembership::where('community_id', $communityId)
            ->where('user_id', $user->id)
            ->where('role', 'organizer')
            ->where('status', 'active')
            ->exists();
    }
}
