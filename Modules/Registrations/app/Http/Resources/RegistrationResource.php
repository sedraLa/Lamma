<?php

namespace Modules\Registrations\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class RegistrationResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id'               => $this->id,
            'event_id'         => $this->event_id,
            'status'           => $this->status,
            'waitlist_position' => $this->waitlist_position,
            'check_in_code'    => $this->status === 'confirmed' ? $this->check_in_code : null,
            'checked_in_at'    => $this->checked_in_at?->toIso8601String(),
            'created_at'       => $this->created_at?->toIso8601String(),
        ];
    }
}
