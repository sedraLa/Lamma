<x-layouts.app>
    <x-slot:title>Edit {{ $community->name }}</x-slot:title>

    <p style="margin-bottom: 0.25rem;"><a href="{{ route('communities.show', $community) }}">&larr; Back</a></p>

    <h1 style="margin-top: 0.5rem;">Edit Community</h1>

    @if ($errors->any())
        <x-alert type="error" message="Please fix the errors below." />
    @endif

    <form method="POST" action="{{ route('communities.update', $community) }}" style="max-width: 600px;">
        @csrf
        @method('PUT')

        <x-form-field label="Name" name="name" :value="old('name', $community->name)" :required="true" />
        <x-form-field label="City" name="city" :value="old('city', $community->city)" :required="true" />
        <x-form-field label="Description" name="description" type="textarea" :value="old('description', $community->description)" rows="4" />

        <button type="submit" style="padding: 0.5rem 1.25rem; background: #1a1a1a; color: #fff; border: none; border-radius: 4px; cursor: pointer;">
            Save Changes
        </button>
        <a href="{{ route('communities.show', $community) }}" style="margin-left: 1rem; color: #555;">Cancel</a>
    </form>
</x-layouts.app>
