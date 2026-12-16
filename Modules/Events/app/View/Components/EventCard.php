<?php

namespace Modules\Events\View\Components;

use Illuminate\View\Component;
use Modules\Events\Models\Event;

class EventCard extends Component
{
    public int $remainingSeats;

    public function __construct(public Event $event)
    {
        $confirmed = $event->registrations()
            ->whereIn('status', ['confirmed', 'attended'])
            ->count();

        $this->remainingSeats = max(0, $event->capacity - $confirmed);
    }

    public function render()
    {
        return view('events::components.event-card');
    }
}
