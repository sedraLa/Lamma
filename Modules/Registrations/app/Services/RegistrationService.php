<?php

namespace Modules\Registrations\Services;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Modules\Communities\Models\CommunityMembership;
use Modules\Events\Models\Event;
use Modules\Registrations\Contracts\RegistrationServiceInterface;
use Modules\Registrations\Events\RegistrationConfirmed;
use Modules\Registrations\Events\RegistrationPromoted;
use Modules\Registrations\Models\Registration;

class RegistrationService implements RegistrationServiceInterface
{
    public function register(Event $event, User $user): Registration
    {
        $registration = DB::transaction(function () use ($event, $user) {
            $event = Event::lockForUpdate()->findOrFail($event->id);

            if ($event->status === 'cancelled' || $event->status === 'ended') {
                abort(422, 'Registration is not open for this event.');
            }

            if (now()->gte($event->starts_at)) {
                abort(422, 'Registration has closed. The event has already started.');
            }

            if ($event->visibility === 'members_only') {
                $isMember = CommunityMembership::where('community_id', $event->community_id)
                    ->where('user_id', $user->id)
                    ->where('status', 'active')
                    ->exists();

                if (! $isMember) {
                    abort(403, 'This event is for community members only.');
                }
            }

            $existing = Registration::where('event_id', $event->id)
                ->where('user_id', $user->id)
                ->first();

            if ($existing && in_array($existing->status, ['confirmed', 'waitlisted', 'attended'])) {
                abort(422, 'You are already registered for this event.');
            }

            $confirmedCount = Registration::where('event_id', $event->id)
                ->whereIn('status', ['confirmed', 'attended'])
                ->count();

            $isAvailable = $confirmedCount < $event->capacity;

            if ($isAvailable) {
                $checkInCode = $this->uniqueCheckInCode();

                if ($existing) {
                    $existing->update([
                        'status'           => 'confirmed',
                        'waitlist_position' => null,
                        'check_in_code'    => $checkInCode,
                        'checked_in_at'    => null,
                    ]);
                    $registration = $existing->fresh();
                } else {
                    $registration = Registration::create([
                        'event_id'         => $event->id,
                        'user_id'          => $user->id,
                        'status'           => 'confirmed',
                        'waitlist_position' => null,
                        'check_in_code'    => $checkInCode,
                    ]);
                }

                $newConfirmedCount = $confirmedCount + 1;
                if ($newConfirmedCount >= $event->capacity && $event->status === 'published') {
                    $event->update(['status' => 'full']);
                }
            } else {
                $nextPosition = Registration::where('event_id', $event->id)
                    ->where('status', 'waitlisted')
                    ->max('waitlist_position') ?? 0;

                $nextPosition++;

                if ($existing) {
                    $existing->update([
                        'status'           => 'waitlisted',
                        'waitlist_position' => $nextPosition,
                        'check_in_code'    => null,
                        'checked_in_at'    => null,
                    ]);
                    $registration = $existing->fresh();
                } else {
                    $registration = Registration::create([
                        'event_id'         => $event->id,
                        'user_id'          => $user->id,
                        'status'           => 'waitlisted',
                        'waitlist_position' => $nextPosition,
                        'check_in_code'    => null,
                    ]);
                }
            }

            return $registration;
        });

        if ($registration->status === 'confirmed') {
            RegistrationConfirmed::dispatch($registration);
        }

        return $registration;
    }

    public function cancel(Registration $registration, User $user): void
    {
        $promoted = null;

        DB::transaction(function () use ($registration, $user, &$promoted) {
            if ($registration->user_id !== $user->id) {
                abort(403, 'You can only cancel your own registrations.');
            }

            if (! in_array($registration->status, ['confirmed', 'waitlisted'])) {
                abort(422, 'This registration cannot be cancelled.');
            }

            $event = Event::lockForUpdate()->findOrFail($registration->event_id);

            if (now()->gte($event->starts_at->subHours(3))) {
                abort(422, 'Cancellations are not allowed less than 3 hours before the event starts.');
            }

            $wasConfirmed = $registration->status === 'confirmed';

            $registration->update([
                'status'           => 'cancelled',
                'waitlist_position' => null,
                'check_in_code'    => null,
            ]);

            if ($wasConfirmed) {
                $promoted = $this->promoteFromWaitlist($event);
            }

            $this->syncEventStatus($event);
        });

        if ($promoted) {
            RegistrationPromoted::dispatch($promoted);
        }
    }

    public function checkIn(Event $event, string $checkInCode, User $organizer): Registration
    {
        return DB::transaction(function () use ($event, $checkInCode, $organizer) {
            $isOrganizer = CommunityMembership::where('community_id', $event->community_id)
                ->where('user_id', $organizer->id)
                ->where('role', 'organizer')
                ->where('status', 'active')
                ->exists();

            if (! $isOrganizer) {
                abort(403, 'Only organizers can perform check-in.');
            }

            if (now()->lt($event->starts_at)) {
                abort(422, 'Check-in is not allowed before the event starts.');
            }

            $registration = Registration::where('event_id', $event->id)
                ->where('check_in_code', $checkInCode)
                ->lockForUpdate()
                ->first();

            if (! $registration) {
                abort(404, 'Check-in code not found for this event.');
            }

            if ($registration->status === 'attended') {
                abort(422, 'This attendee has already been checked in.');
            }

            if ($registration->status !== 'confirmed') {
                abort(422, 'Only confirmed registrations can be checked in.');
            }

            $registration->update([
                'status'       => 'attended',
                'checked_in_at' => now(),
            ]);

            return $registration->fresh();
        });
    }

    private function promoteFromWaitlist(Event $event): ?Registration
    {
        $next = Registration::where('event_id', $event->id)
            ->where('status', 'waitlisted')
            ->orderBy('waitlist_position')
            ->lockForUpdate()
            ->first();

        if (! $next) {
            return null;
        }

        $next->update([
            'status'           => 'confirmed',
            'waitlist_position' => null,
            'check_in_code'    => $this->uniqueCheckInCode(),
        ]);

        Registration::where('event_id', $event->id)
            ->where('status', 'waitlisted')
            ->orderBy('waitlist_position')
            ->get()
            ->each(function (Registration $r, int $index) {
                $r->update(['waitlist_position' => $index + 1]);
            });

        return $next->fresh();
    }

    private function syncEventStatus(Event $event): void
    {
        $confirmed = Registration::where('event_id', $event->id)
            ->whereIn('status', ['confirmed', 'attended'])
            ->count();

        if ($confirmed >= $event->capacity && $event->status !== 'full') {
            $event->update(['status' => 'full']);
        } elseif ($confirmed < $event->capacity && $event->status === 'full') {
            $event->update(['status' => 'published']);
        }
    }

    private function uniqueCheckInCode(): string
    {
        do {
            $code = strtoupper(Str::random(8));
        } while (Registration::where('check_in_code', $code)->exists());

        return $code;
    }
}
