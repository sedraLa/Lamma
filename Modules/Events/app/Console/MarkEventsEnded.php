<?php

namespace Modules\Events\Console;

use Illuminate\Console\Command;
use Modules\Events\Models\Event;

class MarkEventsEnded extends Command
{
    protected $signature   = 'events:mark-ended';
    protected $description = 'Mark published or full events as ended when their end time has passed.';

    public function handle(): int
    {
        $updated = Event::whereIn('status', ['published', 'full'])
            ->where('ends_at', '<', now())
            ->update(['status' => 'ended']);

        $this->info("Marked {$updated} event(s) as ended.");

        return self::SUCCESS;
    }
}
