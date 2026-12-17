<x-layouts.app>
    <x-slot:title>My Registrations</x-slot:title>

    <h1>My Registrations</h1>

    @if (session('success'))
        <x-alert type="success" :message="session('success')" />
    @endif

    <p style="color: #666;">
        Register for events from each <a href="{{ route('events.index') }}">event page</a>.
    </p>
</x-layouts.app>
