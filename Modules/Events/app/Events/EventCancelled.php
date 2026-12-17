<?php

namespace Modules\Events\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Modules\Events\Models\Event;

class EventCancelled
{
    use Dispatchable, SerializesModels;

    public function __construct(public readonly Event $event) {}
}
