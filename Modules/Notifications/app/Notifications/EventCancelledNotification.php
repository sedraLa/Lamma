<?php

namespace Modules\Notifications\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Modules\Events\Models\Event;

class EventCancelledNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(private readonly Event $event) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type'        => 'event_cancelled',
            'event_id'    => $this->event->id,
            'event_title' => $this->event->title,
            'starts_at'   => $this->event->starts_at->toIso8601String(),
        ];
    }
}
