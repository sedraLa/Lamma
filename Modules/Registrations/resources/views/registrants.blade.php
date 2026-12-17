<x-layouts.app>
    <x-slot:title>Registrants — {{ $event->title }}</x-slot:title>

    <x-slot:actions>
        @can('checkIn', [Modules\Registrations\Models\Registration::class, $event])
            <a href="{{ route('registrations.check-in', $event) }}">Check-in</a>
        @endcan
    </x-slot:actions>

    <p style="margin-bottom: 0.25rem;">
        <a href="{{ route('events.show', $event) }}">&larr; {{ $event->title }}</a>
    </p>
    <h1 style="margin-top: 0.5rem;">Registrants</h1>

    @if (session('success'))
        <x-alert type="success" :message="session('success')" />
    @endif

    <x-pagination-info :paginator="$registrations" />

    @if ($registrations->isEmpty())
        <p>No registrations yet.</p>
    @else
        <table style="width: 100%; border-collapse: collapse; background: #fff;">
            <thead>
                <tr style="border-bottom: 2px solid #e0e0e0; text-align: left;">
                    <th style="padding: 0.6rem 0.75rem;">Name</th>
                    <th style="padding: 0.6rem 0.75rem;">Status</th>
                    <th style="padding: 0.6rem 0.75rem;">Waitlist #</th>
                    <th style="padding: 0.6rem 0.75rem;">Check-in Code</th>
                    <th style="padding: 0.6rem 0.75rem;">Checked in at</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($registrations as $registration)
                    <tr style="border-bottom: 1px solid #e0e0e0;">
                        <td style="padding: 0.6rem 0.75rem;">{{ $registration->user->name }}</td>
                        <td style="padding: 0.6rem 0.75rem;">
                            <x-events::status-badge :status="$registration->status" />
                        </td>
                        <td style="padding: 0.6rem 0.75rem;">
                            {{ $registration->waitlist_position ?? '—' }}
                        </td>
                        <td style="padding: 0.6rem 0.75rem; font-family: monospace;">
                            {{ $registration->check_in_code ?? '—' }}
                        </td>
                        <td style="padding: 0.6rem 0.75rem;">
                            {{ $registration->checked_in_at?->format('Y-m-d H:i') ?? '—' }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div style="margin-top: 1rem;">
            {{ $registrations->links() }}
        </div>
    @endif
</x-layouts.app>
