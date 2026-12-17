<?php

namespace Modules\Notifications\Listeners;

use Modules\Notifications\Notifications\RegistrationPromotedNotification;
use Modules\Registrations\Events\RegistrationPromoted;

class SendRegistrationPromotedNotification
{
    public function handle(RegistrationPromoted $event): void
    {
        if (! config('notifications.enabled', true)) {
            return;
        }

        $registration = $event->registration->load(['user', 'event']);

        $registration->user->notify(
            new RegistrationPromotedNotification($registration)
        );
    }
}
