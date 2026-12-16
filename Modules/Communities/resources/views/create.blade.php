<x-layouts.app>
    <x-slot:title>New Community</x-slot:title>

    <h1>New Community</h1>

    @if ($errors->any())
        <x-alert type="error" message="Please fix the errors below." />
    @endif

    <form method="POST" action="{{ route('communities.store') }}" style="max-width: 600px;">
        @csrf

        <x-form-field label="Name" name="name" :value="old('name')" :required="true" />
        <x-form-field label="City" name="city" :value="old('city')" :required="true" />
        <x-form-field label="Description" name="description" type="textarea" :value="old('description')" rows="4" />

        <button type="submit" style="padding: 0.5rem 1.25rem; background: #1a1a1a; color: #fff; border: none; border-radius: 4px; cursor: pointer;">
            Create Community
        </button>
        <a href="{{ route('communities.index') }}" style="margin-left: 1rem; color: #555;">Cancel</a>
    </form>
</x-layouts.app>
