
<?php

namespace Modules\Communities\Policies;

use App\Models\User;
use Modules\Communities\Models\Community;

class CommunityPolicy
{
    public function manage(User $user, Community $community): bool
    {
        return $community->memberships()
            ->where('user_id', $user->id)
            ->where('role', 'organizer')
            ->where('status', 'active')
            ->exists();
    }
}
