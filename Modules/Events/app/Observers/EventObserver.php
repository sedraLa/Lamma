<?php

namespace Modules\Events\Observers;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Modules\Events\Models\Event;

class EventObserver
{
    public function creating(Event $event): void
    {
        if (empty($event->slug)) {
            $event->slug = $this->uniqueSlug($event->title);
        }
    }

    public function created(Event $event): void
    {
        $this->clearCaches($event);
    }

    public function updated(Event $event): void
    {
        $this->clearCaches($event);
    }

    public function deleted(Event $event): void
    {
        $this->clearCaches($event);
    }

    private function uniqueSlug(string $title): string
    {
        $base = Str::slug($title);
        $slug = $base;
        $i    = 1;

        while (Event::where('slug', $slug)->exists()) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }

    private function clearCaches(Event $event): void
    {
        Cache::forget('events.community.' . $event->community_id);
        Cache::forget('events.show.' . $event->id);
    }
}
