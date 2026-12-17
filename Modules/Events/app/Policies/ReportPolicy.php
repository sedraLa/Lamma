<?php

namespace Modules\Events\Policies;

use App\Models\User;
use Modules\Communities\Models\CommunityMembership;
use Modules\Events\Models\Report;

class ReportPolicy
{
    public function review(User $user, Report $report): bool
    {
        $reportable = $report->reportable;

        if (! $reportable) {
            return false;
        }

        $communityId = match (true) {
            $reportable instanceof \Modules\Events\Models\Event      => $reportable->community_id,
            $reportable instanceof \Modules\Communities\Models\Community => $reportable->id,
            $reportable instanceof \Modules\Events\Models\Comment    => $this->communityIdForComment($reportable),
            default => null,
        };

        if (! $communityId) {
            return false;
        }

        return CommunityMembership::where('community_id', $communityId)
            ->where('user_id', $user->id)
            ->where('role', 'organizer')
            ->where('status', 'active')
            ->exists();
    }

    private function communityIdForComment(\Modules\Events\Models\Comment $comment): ?int
    {
        $parent = $comment->commentable;

        return match (true) {
            $parent instanceof \Modules\Events\Models\Event           => $parent->community_id,
            $parent instanceof \Modules\Communities\Models\Community  => $parent->id,
            default => null,
        };
    }
}
