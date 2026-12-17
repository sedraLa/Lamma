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

    @auth
        @php
            $myRegistration = $event->registrations->where('user_id', auth()->id())->first();
        @endphp

        @if (! $myRegistration || $myRegistration->status === 'cancelled')
            @if (in_array($event->status, ['published', 'full']))
                <div style="margin-top: 2rem; padding: 1rem; border: 1px solid #e0e0e0; border-radius: 4px; background: #fff;">
                    <h3 style="margin: 0 0 0.75rem;">Register for this event</h3>
                    <form method="POST" action="{{ route('registrations.store') }}">
                        @csrf
                        <input type="hidden" name="event_id" value="{{ $event->id }}">
                        <button type="submit" style="padding: 0.5rem 1.25rem; background: #1a1a1a; color: #fff; border: none; border-radius: 4px; cursor: pointer;">
                            {{ $event->status === 'full' ? 'Join Waitlist' : 'Register' }}
                        </button>
                    </form>
                </div>
            @endif
        @elseif (in_array($myRegistration->status, ['confirmed', 'waitlisted']))
            <div style="margin-top: 2rem; padding: 1rem; border: 1px solid #e0e0e0; border-radius: 4px; background: #fff;">
                <p style="margin: 0 0 0.5rem;">
                    <strong>Your registration:</strong>
                    <x-events::status-badge :status="$myRegistration->status" />
                    @if ($myRegistration->status === 'waitlisted')
                        <span style="font-size: 0.875rem; color: #666;">(Position {{ $myRegistration->waitlist_position }})</span>
                    @endif
                </p>
                @if ($myRegistration->status === 'confirmed')
                    <p style="margin: 0 0 0.5rem; font-size: 0.875rem; color: #555;">
                        Check-in code: <code style="font-family: monospace; font-weight: bold; letter-spacing: 0.1em;">{{ $myRegistration->check_in_code }}</code>
                    </p>
                @endif
                <form method="POST" action="{{ route('registrations.destroy', $myRegistration) }}">
                    @csrf
                    @method('DELETE')
                    <button
                        type="submit"
                        onclick="return confirm('Cancel your registration?')"
                        style="padding: 0.4rem 1rem; background: #fff; color: #c0392b; border: 1px solid #c0392b; border-radius: 4px; cursor: pointer; font-size: 0.875rem;"
                    >Cancel Registration</button>
                </form>
            </div>
        @elseif ($myRegistration->status === 'attended')
            <div style="margin-top: 2rem; padding: 1rem; border: 1px solid #bbf7d0; border-radius: 4px; background: #dcfce7;">
                <p style="margin: 0; color: #166534;">✓ You attended this event.</p>
            </div>
        @endif

        @can('viewRegistrants', [Modules\Registrations\Models\Registration::class, $event])
            <div style="margin-top: 1.5rem;">
                <a href="{{ route('registrations.registrants', $event) }}" style="font-size: 0.875rem;">
                    View Registrants →
                </a>
            </div>
        @endcan
    @endauth
</x-layouts.app>
