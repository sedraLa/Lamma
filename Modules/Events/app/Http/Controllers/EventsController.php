<?php

namespace Modules\Events\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Modules\Communities\Models\Community;
use Modules\Events\Contracts\EventServiceInterface;
use Modules\Events\Http\Requests\StoreEventRequest;
use Modules\Events\Http\Requests\UpdateEventRequest;
use Modules\Events\Models\Category;
use Modules\Events\Models\Event;

class EventsController extends Controller
{
    public function __construct(
        private EventServiceInterface $eventService
    ) {}

    public function index()
    {
        $events = Event::with(['community', 'category', 'creator'])
            ->latest()
            ->paginate(12);

        return view('events::index', compact('events'));
    }

    public function create()
    {
        $communities = Community::all();
        $categories  = Category::all();

        return view('events::create', compact('communities', 'categories'));
    }

    public function store(StoreEventRequest $request)
    {
        Gate::authorize('create', [Event::class, (int) $request->community_id]);

        $data = $request->validated();

        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request->file('cover_image')
                ->store('events/covers', 'public');
        }

        $event = $this->eventService->create($data, $request->user());

        return redirect()
            ->route('events.show', $event)
            ->with('success', 'Event created successfully.');
    }

    public function show(Event $event)
    {
        $event->load([
            'community',
            'category',
            'creator',
            'registrations',
            'comments.user',
            'comments.attachments',
            'attachments',
        ]);

        return view('events::show', compact('event'));
    }

    public function edit(Event $event)
    {
        Gate::authorize('update', $event);

        $categories = Category::all();

        return view('events::edit', compact('event', 'categories'));
    }

    public function update(UpdateEventRequest $request, Event $event)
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

        $this->eventService->update($event, $data);

        if ($imageReplaced && $oldImage) {
            Storage::disk('public')->delete($oldImage);
        }

        return redirect()
            ->route('events.show', $event)
            ->with('success', 'Event updated successfully.');
    }

    public function destroy(Event $event)
    {
        Gate::authorize('delete', $event);

        $this->eventService->delete($event);

        return redirect()
            ->route('events.index')
            ->with('success', 'Event deleted successfully.');
    }
}
