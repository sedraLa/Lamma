<?php

namespace Modules\Events\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Modules\Events\Contracts\EventServiceInterface;
use Modules\Events\Http\Requests\StoreEventRequest;
use Modules\Events\Http\Requests\UpdateEventRequest;
use Modules\Events\Models\Event;

class EventController extends Controller
{
    public function __construct(
        private EventServiceInterface $eventService
    ) {}

    public function index(): JsonResponse
    {
        $events = Event::with(['community', 'category', 'creator'])
            ->latest()
            ->paginate(12);

        return response()->json([
            'message' => 'Events retrieved successfully.',
            'data'    => $events,
        ]);
    }

    public function store(StoreEventRequest $request): JsonResponse
    {
        Gate::authorize('create', [Event::class, (int) $request->community_id]);

        $data = $request->validated();

        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request->file('cover_image')
                ->store('events/covers', 'public');
        }

        $event = $this->eventService->create($data, $request->user());

        return response()->json([
            'message' => 'Event created successfully.',
            'data'    => $event->load(['community', 'category', 'creator']),
        ], 201);
    }

    public function show(Event $event): JsonResponse
    {
        return response()->json([
            'data' => $event->load(['community', 'category', 'creator']),
        ]);
    }

    public function update(UpdateEventRequest $request, Event $event): JsonResponse
    {
        Gate::authorize('update', $event);

        $data        = $request->validated();
        $oldImage    = $event->cover_image;
        $imageReplaced = false;

        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request->file('cover_image')
                ->store('events/covers', 'public');
            $imageReplaced = true;
        } else {
            $data['cover_image'] = $oldImage;
        }

        $event = $this->eventService->update($event, $data);

        if ($imageReplaced && $oldImage) {
            Storage::disk('public')->delete($oldImage);
        }

        return response()->json([
            'message' => 'Event updated successfully.',
            'data'    => $event->load(['community', 'category', 'creator']),
        ]);
    }

    public function destroy(Event $event): JsonResponse
    {
        Gate::authorize('delete', $event);

        $this->eventService->delete($event);

        return response()->json([
            'message' => 'Event deleted successfully.',
        ]);
    }
}
