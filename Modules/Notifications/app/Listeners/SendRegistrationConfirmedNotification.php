<?php

namespace Modules\Notifications\Listeners;

use Modules\Notifications\Notifications\RegistrationConfirmedNotification;
use Modules\Registrations\Events\RegistrationConfirmed;

class SendRegistrationConfirmedNotification
{
    public function handle(RegistrationConfirmed $event): void
    {
        if (! config('notifications.enabled', true)) {
            return;
        }

        $registration = $event->registration->load('user');

        $registration->user->notify(
            new RegistrationConfirmedNotification($registration)
        );
    }
}
