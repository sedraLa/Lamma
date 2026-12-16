<x-layouts.app>
    <x-slot:title>Edit {{ $community->name }}</x-slot:title>

    <p style="margin-bottom: 0.25rem;"><a href="{{ route('communities.show', $community) }}">&larr; Back</a></p>

    <h1 style="margin-top: 0.5rem;">Edit Community</h1>

    @if ($errors->any())
        <ul style="color: red; margin-bottom: 1rem; padding-left: 1.25rem;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="{{ route('communities.update', $community) }}" style="max-width: 600px;">
        @csrf
        @method('PUT')

        <div style="margin-bottom: 1rem;">
            <label for="name" style="display: block; margin-bottom: 0.25rem;">Name</label>
            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name', $community->name) }}"
                required
                style="width: 100%; padding: 0.5rem; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;"
            >
        </div>

        <div style="margin-bottom: 1rem;">
            <label for="city" style="display: block; margin-bottom: 0.25rem;">City</label>
            <input
                type="text"
                id="city"
                name="city"
                value="{{ old('city', $community->city) }}"
                required
                style="width: 100%; padding: 0.5rem; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;"
            >
        </div>

        <div style="margin-bottom: 1rem;">
            <label for="description" style="display: block; margin-bottom: 0.25rem;">Description</label>
            <textarea
                id="description"
                name="description"
                rows="4"
                style="width: 100%; padding: 0.5rem; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;"
            >{{ old('description', $community->description) }}</textarea>
        </div>

        <button type="submit" style="padding: 0.5rem 1.25rem; background: #1a1a1a; color: #fff; border: none; border-radius: 4px; cursor: pointer;">
            Save Changes
        </button>
        <a href="{{ route('communities.show', $community) }}" style="margin-left: 1rem; color: #555;">Cancel</a>
    </form>
</x-layouts.app>
