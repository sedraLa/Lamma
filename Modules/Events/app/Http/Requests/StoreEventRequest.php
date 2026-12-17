<?php

namespace Modules\Events\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreEventRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'community_id' => ['required', 'integer', 'exists:communities,id'],
            'category_id'  => ['required', 'integer', 'exists:categories,id'],
            'title'        => ['required', 'string', 'min:3', 'max:150'],
            'description'  => ['required', 'string', 'max:5000'],
            'type'         => ['required', Rule::in(['in_person', 'online'])],
            'visibility'   => ['required', Rule::in(['public', 'members_only'])],
            'capacity'     => ['required', 'integer', 'min:1'],
            'location'     => ['nullable', 'required_if:type,in_person', 'string', 'max:255'],
            'meeting_url'  => ['nullable', 'required_if:type,online', 'url', 'max:500'],
            'starts_at'    => ['required', 'date', 'after:now'],
            'ends_at'      => ['required', 'date', 'after:starts_at'],
            'cover_image'  => ['nullable', 'image', 'max:2048'],
        ];
    }
}
