<?php

namespace Modules\Events\Http\Controllers;

use App\Http\Concerns\ApiResponse;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Modules\Events\Contracts\EventServiceInterface;
use Modules\Events\Http\Requests\StoreEventRequest;
use Modules\Events\Http\Requests\UpdateEventRequest;
use Modules\Events\Http\Resources\EventResource;
use Modules\Events\Models\Event;

class EventController extends Controller
{
    use ApiResponse;

    public function __construct(
        private EventServiceInterface $eventService
    ) {}

    public function index(Request $request): JsonResponse
    {
        $query = Event::with(['community', 'category', 'creator'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('community_id')) {
            $query->where('community_id', (int) $request->community_id);
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        $events = $query->paginate(12);

        return $this->success('Events retrieved successfully.', EventResource::collection($events));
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
        $event->load(['community', 'category', 'creator']);

        return $this->success('Event created successfully.', new EventResource($event), 201);
    }

    public function show(Event $event): JsonResponse
    {
        $event->load(['community', 'category', 'creator']);

        return $this->success('Event retrieved successfully.', new EventResource($event));
    }

    public function update(UpdateEventRequest $request, Event $event): JsonResponse
    {
        Gate::authorize('update', $event);

        $data          = $request->validated();
        $oldImage      = $event->cover_image;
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

        $event->load(['community', 'category', 'creator']);

        return $this->success('Event updated successfully.', new EventResource($event));
    }

    public function destroy(Event $event): JsonResponse
    {
        Gate::authorize('delete', $event);

        $this->eventService->delete($event);

        return $this->deleted('Event deleted successfully.');
    }
}
