<?php

namespace Modules\Registrations\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Modules\Events\Models\Event;
use Modules\Registrations\Contracts\RegistrationServiceInterface;
use Modules\Registrations\Http\Requests\StoreRegistrationRequest;
use Modules\Registrations\Models\Registration;

class RegistrationController extends Controller
{
    public function __construct(
        private RegistrationServiceInterface $registrationService
    ) {}

    public function store(StoreRegistrationRequest $request): JsonResponse
    {
        $event = Event::findOrFail($request->event_id);

        $registration = $this->registrationService->register($event, $request->user());

        return response()->json([
            'message' => $registration->status === 'confirmed'
                ? 'You are registered for this event.'
                : 'You have been added to the waitlist.',
            'data' => [
                'id'               => $registration->id,
                'status'           => $registration->status,
                'waitlist_position' => $registration->waitlist_position,
                'check_in_code'    => $registration->status === 'confirmed' ? $registration->check_in_code : null,
            ],
        ], 201);
    }

    public function destroy(Request $request, Registration $registration): JsonResponse
    {
        Gate::authorize('cancel', $registration);

        $this->registrationService->cancel($registration, $request->user());

        return response()->json([
            'message' => 'Registration cancelled successfully.',
        ]);
    }

    public function status(Request $request, Event $event): JsonResponse
    {
        $registration = Registration::where('event_id', $event->id)
            ->where('user_id', $request->user()->id)
            ->first();

        if (! $registration) {
            return response()->json(['data' => null, 'message' => 'Not registered.']);
        }

        return response()->json([
            'data' => [
                'id'               => $registration->id,
                'status'           => $registration->status,
                'waitlist_position' => $registration->waitlist_position,
            ],
        ]);
    }
}
