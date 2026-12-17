<?php

namespace Modules\Registrations\Policies;

use App\Models\User;
use Modules\Communities\Models\CommunityMembership;
use Modules\Events\Models\Event;
use Modules\Registrations\Models\Registration;

class RegistrationPolicy
{
    public function cancel(User $user, Registration $registration): bool
    {
        return $registration->user_id === $user->id;
    }

    public function viewRegistrants(User $user, Event $event): bool
    {
        return $this->isOrganizerOf($user, $event->community_id);
    }

    public function checkIn(User $user, Event $event): bool
    {
        return $this->isOrganizerOf($user, $event->community_id);
    }

    private function isOrganizerOf(User $user, int $communityId): bool
    {
        return CommunityMembership::where('community_id', $communityId)
            ->where('user_id', $user->id)
            ->where('role', 'organizer')
            ->where('status', 'active')
            ->exists();
    }
}
