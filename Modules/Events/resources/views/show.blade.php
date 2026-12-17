<x-layouts.app>
    <x-slot:title>{{ $event->title }}</x-slot:title>

    <x-slot:actions>
        @can('update', $event)
            <a href="{{ route('events.edit', $event) }}">Edit</a>
        @endcan
    </x-slot:actions>

    @if (session('success'))
        <x-alert type="success" :message="session('success')" />
    @endif

    <p style="margin-bottom: 0.25rem;">
        <a href="{{ route('events.index') }}">&larr; All Events</a>
    </p>

    <div style="display: flex; align-items: center; gap: 0.75rem; margin: 0.5rem 0 0.25rem;">
        <h1 style="margin: 0;">{{ $event->title }}</h1>
        <x-events::status-badge :status="$event->status" />
    </div>

    <p style="color: #666; margin: 0.25rem 0;">
        @datetime($event->starts_at)
        &mdash;
        @datetime($event->ends_at)
    </p>

    <p style="color: #666; margin: 0.25rem 0; font-size: 0.875rem;">
        {{ $event->community->name }} &middot; {{ $event->category->name }}
    </p>

    <p style="margin: 0.5rem 0; font-size: 0.875rem;">
        @seats($event)
    </p>

    @if ($event->location)
        <p style="margin: 0.5rem 0; font-size: 0.875rem;">
            📍 {{ $event->location }}
        </p>
    @endif

    @if ($event->meeting_url)
        <p style="margin: 0.5rem 0; font-size: 0.875rem;">
            🔗 <a href="{{ $event->meeting_url }}" target="_blank" rel="noopener">Join online</a>
        </p>
    @endif

    @if ($event->cover_image)
        <img
            src="{{ asset('storage/' . $event->cover_image) }}"
            alt="{{ $event->title }}"
            style="margin-top: 1rem; max-width: 100%; height: auto; border-radius: 4px; display: block;"
        >
    @endif

    <div style="margin-top: 1rem; line-height: 1.6;">
        {{ $event->description }}
    </div>

    @can('delete', $event)
        <div style="margin-top: 2rem;">
            <form method="POST" action="{{ route('events.destroy', $event) }}">
                @csrf
                @method('DELETE')
                <button
                    type="submit"
                    onclick="return confirm('Delete this event?')"
                    style="padding: 0.5rem 1rem; background: #c0392b; color: #fff; border: none; border-radius: 4px; cursor: pointer;"
                >Delete</button>
            </form>
        </div>
    @endcan
</x-layouts.app>
