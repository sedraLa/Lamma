<?php

namespace Modules\Events\Policies;

use App\Models\User;
use Modules\Communities\Models\CommunityMembership;
use Modules\Events\Models\Attachment;
use Modules\Events\Models\Comment;
use Modules\Events\Models\Event;

class AttachmentPolicy
{
    public function store(User $user, object $attachable): bool
    {
        if ($attachable instanceof Event) {
            return CommunityMembership::where('community_id', $attachable->community_id)
                ->where('user_id', $user->id)
                ->where('status', 'active')
                ->exists();
        }

        if ($attachable instanceof Comment) {
            return $attachable->user_id === $user->id;
        }

        return false;
    }

    public function download(User $user, Attachment $attachment): bool
    {
        $attachable = $attachment->attachable;

        if ($attachable instanceof Event) {
            return CommunityMembership::where('community_id', $attachable->community_id)
                ->where('user_id', $user->id)
                ->where('status', 'active')
                ->exists()
                || $attachable->registrations()->where('user_id', $user->id)->exists();
        }

        if ($attachable instanceof Comment) {
            $parent = $attachable->commentable;

            if ($parent instanceof Event) {
                return CommunityMembership::where('community_id', $parent->community_id)
                    ->where('user_id', $user->id)
                    ->where('status', 'active')
                    ->exists()
                    || $parent->registrations()->where('user_id', $user->id)->exists();
            }
        }

        return $attachment->user_id === $user->id;
    }

    public function delete(User $user, Attachment $attachment): bool
    {
        return $attachment->user_id === $user->id;
    }
}
