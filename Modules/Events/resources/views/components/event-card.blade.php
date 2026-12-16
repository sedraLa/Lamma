<article {{ $attributes->merge(['style' => 'border: 1px solid #ddd; border-radius: 4px; padding: 1rem; background: #fff;']) }}>
    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 0.5rem;">
        <h3 style="margin: 0;">
            @if (Route::has('events.show'))
                <a href="{{ route('events.show', $event) }}" style="text-decoration: none; color: #1a1a1a;">
                    {{ $event->title }}
                </a>
            @else
                {{ $event->title }}
            @endif
        </h3>
        <x-events::status-badge :status="$event->status" />
    </div>

    <p style="margin: 0 0 0.25rem; color: #666; font-size: 0.875rem;">
        @datetime($event->starts_at)
    </p>

    @if ($event->location)
        <p style="margin: 0 0 0.25rem; color: #666; font-size: 0.875rem;">{{ $event->location }}</p>
    @endif

    <p style="margin: 0.5rem 0 0; font-size: 0.875rem;">
        @seats($event)
    </p>
</article>
