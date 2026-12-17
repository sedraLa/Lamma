<?php

namespace Modules\Events\Services;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Modules\Events\Contracts\EventServiceInterface;
use Modules\Events\Events\EventCancelled;
use Modules\Events\Models\Event;

class EventService implements EventServiceInterface
{
    public function create(array $data, User $creator): Event
    {
        return DB::transaction(function () use ($data, $creator) {
            return Event::create([
                'community_id' => $data['community_id'],
                'category_id'  => $data['category_id'],
                'created_by'   => $creator->id,
                'title'        => $data['title'],
                'slug'         => $this->uniqueSlug($data['title']),
                'description'  => $data['description'],
                'type'         => $data['type'],
                'visibility'   => $data['visibility'],
                'status'       => 'draft',
                'capacity'     => $data['capacity'],
                'location'     => $data['location'] ?? null,
                'meeting_url'  => $data['meeting_url'] ?? null,
                'starts_at'    => $data['starts_at'],
                'ends_at'      => $data['ends_at'],
                'cover_image'  => $data['cover_image'] ?? null,
            ]);
        });
    }

    public function update(Event $event, array $data): Event
    {
        $event->update([
            'category_id'  => $data['category_id'],
            'title'        => $data['title'],
            'description'  => $data['description'],
            'type'         => $data['type'],
            'visibility'   => $data['visibility'],
            'capacity'     => $data['capacity'],
            'location'     => $data['location'] ?? null,
            'meeting_url'  => $data['meeting_url'] ?? null,
            'starts_at'    => $data['starts_at'],
            'ends_at'      => $data['ends_at'],
            'cover_image'  => $data['cover_image'] ?? null,
        ]);

        return $event;
    }

    public function cancel(Event $event): void
    {
        $event->update(['status' => 'cancelled']);
        EventCancelled::dispatch($event);
    }

    public function delete(Event $event): bool
    {
        $image = $event->cover_image;

        $deleted = $event->delete();

        if ($deleted && $image) {
            Storage::disk('public')->delete($image);
        }

        return $deleted;
    }

    private function uniqueSlug(string $title): string
    {
        $base = Str::slug($title);
        $slug = $base;
        $i    = 1;

        while (Event::where('slug', $slug)->exists()) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }
}
