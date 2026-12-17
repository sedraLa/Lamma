<?php

namespace Modules\Notifications\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Modules\Registrations\Models\Registration;

class RegistrationConfirmedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(private readonly Registration $registration) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $event = $this->registration->event;

        return [
            'type'             => 'registration_confirmed',
            'event_id'         => $event->id,
            'event_title'      => $event->title,
            'starts_at'        => $event->starts_at->toIso8601String(),
            'check_in_code'    => $this->registration->check_in_code,
        ];
    }
}
