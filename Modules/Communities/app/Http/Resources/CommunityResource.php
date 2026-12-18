<?php

namespace Modules\Communities\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CommunityResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id'          => $this->id,
            'name'        => $this->name,
            'slug'        => $this->slug,
            'description' => $this->description,
            'city'        => $this->city,
            'created_at'  => $this->created_at?->toIso8601String(),
            'creator'     => $this->whenLoaded('creator', fn () => new UserResource($this->creator)),
        ];
    }
}
