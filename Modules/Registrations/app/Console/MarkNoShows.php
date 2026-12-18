<?php

namespace Modules\Registrations\Console;

use Illuminate\Console\Command;
use Modules\Registrations\Models\Registration;

class MarkNoShows extends Command
{
    protected $signature   = 'registrations:mark-no-shows';
    protected $description = 'Mark confirmed registrations as no_show for events that have ended.';

    public function handle(): int
    {
        $updated = Registration::where('status', 'confirmed')
            ->whereHas('event', fn ($q) => $q->where('status', 'ended'))
            ->update(['status' => 'no_show']);

        $this->info("Marked {$updated} registration(s) as no_show.");

        return self::SUCCESS;
    }
}
