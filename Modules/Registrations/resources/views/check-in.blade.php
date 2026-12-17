<x-layouts.app>
    <x-slot:title>Check-in — {{ $event->title }}</x-slot:title>

    <x-slot:actions>
        <a href="{{ route('registrations.registrants', $event) }}">Registrants</a>
    </x-slot:actions>

    <p style="margin-bottom: 0.25rem;">
        <a href="{{ route('events.show', $event) }}">&larr; {{ $event->title }}</a>
    </p>
    <h1 style="margin-top: 0.5rem;">Check-in</h1>

    @if (session('success'))
        <x-alert type="success" :message="session('success')" />
    @endif

    @if ($errors->any())
        <x-alert type="error" message="Please fix the errors below." />
    @endif

    <form method="POST" action="{{ route('registrations.check-in.submit', $event) }}" style="max-width: 400px;">
        @csrf

        <x-form-field
            label="Check-in Code"
            name="check_in_code"
            :value="old('check_in_code')"
            :required="true"
            style="text-transform: uppercase; letter-spacing: 0.1em; font-family: monospace;"
        />

        <button type="submit" style="padding: 0.5rem 1.25rem; background: #1a1a1a; color: #fff; border: none; border-radius: 4px; cursor: pointer;">
            Check In
        </button>
    </form>
</x-layouts.app>
