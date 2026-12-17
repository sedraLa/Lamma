<?php

namespace Modules\Notifications\Listeners;

use Modules\Events\Events\EventCancelled;
use Modules\Notifications\Notifications\EventCancelledNotification;
use Modules\Registrations\Models\Registration;

class SendEventCancelledNotifications
{
    public function handle(EventCancelled $event): void
    {
        if (! config('notifications.enabled', true)) {
            return;
        }

        Registration::with('user')
            ->where('event_id', $event->event->id)
            ->whereIn('status', ['confirmed', 'waitlisted'])
            ->get()
            ->each(function (Registration $registration) use ($event) {
                $registration->user->notify(
                    new EventCancelledNotification($event->event)
                );
            });
    }
}
