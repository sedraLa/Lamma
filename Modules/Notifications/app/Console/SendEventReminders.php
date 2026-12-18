<?php

namespace Modules\Notifications\Console;

use Illuminate\Console\Command;
use Modules\Events\Models\Event;
use Modules\Notifications\Notifications\EventReminderNotification;
use Modules\Registrations\Models\Registration;

class SendEventReminders extends Command
{
    protected $signature   = 'events:send-reminders';
    protected $description = 'Send 24-hour reminders to confirmed attendees of upcoming events.';

    public function handle(): int
    {
        if (! config('notifications.enabled', true)) {
            $this->info('Notifications are disabled. Skipping.');
            return self::SUCCESS;
        }

        $windowStart = now()->addHours(23);
        $windowEnd   = now()->addHours(25);

        $events = Event::whereIn('status', ['published', 'full'])
            ->whereBetween('starts_at', [$windowStart, $windowEnd])
            ->with(['registrations.user', 'registrations.event'])
            ->get();

        $sent = 0;

        foreach ($events as $event) {
            foreach ($event->registrations as $registration) {
                if ($registration->status !== 'confirmed') {
                    continue;
                }

                $alreadySent = $registration->user->notifications()
                    ->where('type', EventReminderNotification::class)
                    ->where('data', 'LIKE', '%"event_id":' . $event->id . '%')
                    ->exists();

                if ($alreadySent) {
                    continue;
                }

                $registration->user->notify(new EventReminderNotification($registration));
                $sent++;
            }
        }

        $this->info("Sent {$sent} reminder(s).");

        return self::SUCCESS;
    }
}
