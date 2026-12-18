<?php

namespace Modules\Events\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;
use Modules\Communities\Http\Resources\CommunityResource;

class EventResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id'          => $this->id,
            'title'       => $this->title,
            'slug'        => $this->slug,
            'description' => $this->description,
            'type'        => $this->type,
            'visibility'  => $this->visibility,
            'status'      => $this->status,
            'capacity'    => $this->capacity,
            'location'    => $this->location,
            'meeting_url' => $this->meeting_url,
            'starts_at'   => $this->starts_at?->toIso8601String(),
            'ends_at'     => $this->ends_at?->toIso8601String(),
            'cover_image' => $this->cover_image
                ? Storage::disk('public')->url($this->cover_image)
                : null,
            'created_at'  => $this->created_at?->toIso8601String(),
            'community'   => $this->whenLoaded('community', fn () => new CommunityResource($this->community)),
            'category'    => $this->whenLoaded('category',  fn () => new CategoryResource($this->category)),
            'creator'     => $this->whenLoaded('creator',   fn () => new UserResource($this->creator)),
        ];
    }
}
