<?php

namespace Modules\Registrations\Http\Controllers;

use App\Http\Concerns\ApiResponse;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Modules\Events\Models\Event;
use Modules\Registrations\Contracts\RegistrationServiceInterface;
use Modules\Registrations\Http\Requests\StoreRegistrationRequest;
use Modules\Registrations\Http\Resources\RegistrationResource;
use Modules\Registrations\Models\Registration;

class RegistrationController extends Controller
{
    use ApiResponse;

    public function __construct(
        private RegistrationServiceInterface $registrationService
    ) {}

    public function store(StoreRegistrationRequest $request): JsonResponse
    {
        $event = Event::findOrFail($request->event_id);

        $registration = $this->registrationService->register($event, $request->user());

        $message = $registration->status === 'confirmed'
            ? 'You are registered for this event.'
            : 'You have been added to the waitlist.';

        return $this->success($message, new RegistrationResource($registration), 201);
    }

    public function destroy(Request $request, Registration $registration): JsonResponse
    {
        Gate::authorize('cancel', $registration);

        $this->registrationService->cancel($registration, $request->user());

        return $this->deleted('Registration cancelled successfully.');
    }

    public function status(Request $request, Event $event): JsonResponse
    {
        $registration = Registration::where('event_id', $event->id)
            ->where('user_id', $request->user()->id)
            ->first();

        if (! $registration) {
            return response()->json([
                'success' => true,
                'message' => 'Not registered.',
                'data'    => null,
            ]);
        }

        return $this->success(
            'Registration status retrieved.',
            new RegistrationResource($registration)
        );
    }
}
