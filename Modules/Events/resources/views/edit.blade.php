<x-layouts.app>
    <x-slot:title>Edit {{ $event->title }}</x-slot:title>

    <p style="margin-bottom: 0.25rem;"><a href="{{ route('events.show', $event) }}">&larr; Back</a></p>
    <h1 style="margin-top: 0.5rem;">Edit Event</h1>

    @if ($errors->any())
        <x-alert type="error" message="Please fix the errors below." />
    @endif

    <form method="POST" action="{{ route('events.update', $event) }}" enctype="multipart/form-data" style="max-width: 680px;">
        @csrf
        @method('PUT')

        <div style="margin-bottom: 1rem;">
            <label for="category_id" style="display: block; margin-bottom: 0.25rem;">Category <span style="color: #dc2626;">*</span></label>
            <select id="category_id" name="category_id" required style="width: 100%; padding: 0.5rem; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;">
                <option value="">— Select category —</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" {{ old('category_id', $event->category_id) == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id') <p style="color: #dc2626; font-size: 0.875rem; margin: 0.25rem 0 0;">{{ $message }}</p> @enderror
        </div>

        <x-form-field label="Title" name="title" :value="old('title', $event->title)" :required="true" />
        <x-form-field label="Description" name="description" type="textarea" :value="old('description', $event->description)" :required="true" rows="5" />

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
            <div>
                <label for="type" style="display: block; margin-bottom: 0.25rem;">Type <span style="color: #dc2626;">*</span></label>
                <select id="type" name="type" required style="width: 100%; padding: 0.5rem; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;">
                    <option value="in_person" {{ old('type', $event->type) === 'in_person' ? 'selected' : '' }}>In Person</option>
                    <option value="online"    {{ old('type', $event->type) === 'online'    ? 'selected' : '' }}>Online</option>
                </select>
                @error('type') <p style="color: #dc2626; font-size: 0.875rem; margin: 0.25rem 0 0;">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="visibility" style="display: block; margin-bottom: 0.25rem;">Visibility <span style="color: #dc2626;">*</span></label>
                <select id="visibility" name="visibility" required style="width: 100%; padding: 0.5rem; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;">
                    <option value="public"       {{ old('visibility', $event->visibility) === 'public'       ? 'selected' : '' }}>Public</option>
                    <option value="members_only" {{ old('visibility', $event->visibility) === 'members_only' ? 'selected' : '' }}>Members Only</option>
                </select>
                @error('visibility') <p style="color: #dc2626; font-size: 0.875rem; margin: 0.25rem 0 0;">{{ $message }}</p> @enderror
            </div>
        </div>

        <x-form-field label="Capacity" name="capacity" type="number" :value="old('capacity', $event->capacity)" :required="true" min="1" />
        <x-form-field label="Location" name="location" :value="old('location', $event->location)" />
        <x-form-field label="Meeting URL" name="meeting_url" type="url" :value="old('meeting_url', $event->meeting_url)" />

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
            <x-form-field label="Starts at" name="starts_at" type="datetime-local"
                :value="old('starts_at', $event->starts_at?->format('Y-m-d\TH:i'))" :required="true" />
            <x-form-field label="Ends at"   name="ends_at"   type="datetime-local"
                :value="old('ends_at',   $event->ends_at?->format('Y-m-d\TH:i'))"   :required="true" />
        </div>

        <div style="margin-bottom: 1rem;">
            <label for="cover_image" style="display: block; margin-bottom: 0.25rem;">Cover Image</label>
            @if ($event->cover_image)
                <img
                    src="{{ asset('storage/' . $event->cover_image) }}"
                    alt="{{ $event->title }}"
                    style="display: block; max-width: 200px; height: auto; border-radius: 4px; margin-bottom: 0.5rem;"
                >
            @endif
            <input type="file" id="cover_image" name="cover_image" accept="image/*"
                style="width: 100%; padding: 0.5rem; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;">
            @error('cover_image') <p style="color: #dc2626; font-size: 0.875rem; margin: 0.25rem 0 0;">{{ $message }}</p> @enderror
        </div>

        <button type="submit" style="padding: 0.5rem 1.25rem; background: #1a1a1a; color: #fff; border: none; border-radius: 4px; cursor: pointer;">
            Save Changes
        </button>
        <a href="{{ route('events.show', $event) }}" style="margin-left: 1rem; color: #555;">Cancel</a>
    </form>
</x-layouts.app>
