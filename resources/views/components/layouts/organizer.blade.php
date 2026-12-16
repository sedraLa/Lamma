<x-layouts.app>
    <x-slot:title>{{ $title ?? 'Dashboard' }}</x-slot:title>

    <x-slot:actions>{{ $actions ?? '' }}</x-slot:actions>

    <div style="display: flex; gap: 2rem; align-items: flex-start;">

        <nav style="min-width: 180px; background: #fff; border: 1px solid #e0e0e0; border-radius: 4px; padding: 1rem;">
            <p style="font-weight: 600; margin: 0 0 0.75rem; font-size: 0.875rem; color: #6b7280; text-transform: uppercase; letter-spacing: 0.05em;">منظم</p>
            @if (Route::has('communities.index'))
                <a href="{{ route('communities.index') }}" style="display: block; padding: 0.4rem 0; color: #374151; text-decoration: none; font-size: 0.9rem;">المجتمعات</a>
            @endif
            @if (Route::has('events.index'))
                <a href="{{ route('events.index') }}" style="display: block; padding: 0.4rem 0; color: #374151; text-decoration: none; font-size: 0.9rem;">الفعاليات</a>
            @endif
            @if (Route::has('registrations.index'))
                <a href="{{ route('registrations.index') }}" style="display: block; padding: 0.4rem 0; color: #374151; text-decoration: none; font-size: 0.9rem;">التسجيلات</a>
            @endif
        </nav>

        <div style="flex: 1; min-width: 0;">
            {{ $slot }}
        </div>

    </div>
</x-layouts.app>
