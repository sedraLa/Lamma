<?php

namespace Modules\Registrations\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Modules\Events\Models\Event;
use Modules\Registrations\Contracts\RegistrationServiceInterface;
use Modules\Registrations\Http\Requests\CheckInRequest;
use Modules\Registrations\Http\Requests\StoreRegistrationRequest;
use Modules\Registrations\Models\Registration;

class RegistrationsController extends Controller
{
    public function __construct(
        private RegistrationServiceInterface $registrationService
    ) {}

    public function store(StoreRegistrationRequest $request)
    {
        $event = Event::findOrFail($request->event_id);

        $registration = $this->registrationService->register($event, $request->user());

        $message = $registration->status === 'confirmed'
            ? 'You are registered for this event.'
            : 'You have been added to the waitlist at position ' . $registration->waitlist_position . '.';

        return redirect()
            ->route('events.show', $event)
            ->with('success', $message);
    }

    public function destroy(Request $request, Registration $registration)
    {
        Gate::authorize('cancel', $registration);

        $event = $registration->event;

        $this->registrationService->cancel($registration, $request->user());

        return redirect()
            ->route('events.show', $event)
            ->with('success', 'Your registration has been cancelled.');
    }

    public function registrants(Event $event)
    {
        Gate::authorize('viewRegistrants', [Registration::class, $event]);

        $registrations = Registration::with('user')
            ->where('event_id', $event->id)
            ->orderByRaw("FIELD(status, 'confirmed', 'attended', 'waitlisted', 'cancelled', 'no_show')")
            ->orderBy('waitlist_position')
            ->paginate(30);

        return view('registrations::registrants', compact('event', 'registrations'));
    }

    public function checkInForm(Event $event)
    {
        Gate::authorize('checkIn', [Registration::class, $event]);

        return view('registrations::check-in', compact('event'));
    }

    public function checkIn(CheckInRequest $request, Event $event)
    {
        Gate::authorize('checkIn', [Registration::class, $event]);

        $registration = $this->registrationService->checkIn(
            $event,
            strtoupper($request->check_in_code),
            $request->user()
        );

        return redirect()
            ->route('registrations.check-in', $event)
            ->with('success', 'Checked in: ' . $registration->user->name);
    }
}
