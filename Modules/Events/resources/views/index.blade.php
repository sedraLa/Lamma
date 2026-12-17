<x-layouts.app>
    <x-slot:title>Events</x-slot:title>

    <x-slot:actions>
        @auth
            <a href="{{ route('events.create') }}">New Event</a>
        @endauth
    </x-slot:actions>

    <h1>Events</h1>

    @if (session('success'))
        <x-alert type="success" :message="session('success')" />
    @endif

    @if ($events->isEmpty())
        <p>No events yet.</p>
    @else
        <x-pagination-info :paginator="$events" />

        <div style="display: grid; gap: 1rem;">
            @foreach ($events as $event)
                <x-events::card :event="$event" />
            @endforeach
        </div>

        <div style="margin-top: 1.5rem;">
            {{ $events->links() }}
        </div>
    @endif
</x-layouts.app>
