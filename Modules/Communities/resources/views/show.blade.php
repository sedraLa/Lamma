<x-layouts.app>
    <x-slot:title>{{ $community->name }}</x-slot:title>

    <x-slot:actions>
        @can('manage', $community)
            <a href="{{ route('communities.edit', $community) }}">Edit</a>
        @endcan
    </x-slot:actions>

    @if (session('success'))
        <x-alert type="success" :message="session('success')" />
    @endif

    <p style="margin-bottom: 0.25rem;"><a href="{{ route('communities.index') }}">&larr; All Communities</a></p>

    <h1 style="margin-top: 0.5rem;">{{ $community->name }}</h1>
    <p style="color: #666;">{{ $community->city }}</p>

    @if ($community->description)
        <p style="margin-top: 1rem;">{{ $community->description }}</p>
    @endif

    @organizer($community)
        <div style="margin-top: 2rem;">
            <form method="POST" action="{{ route('communities.destroy', $community) }}">
                @csrf
                @method('DELETE')
                <button
                    type="submit"
                    onclick="return confirm('Delete this community?')"
                    style="padding: 0.5rem 1rem; background: #c0392b; color: #fff; border: none; border-radius: 4px; cursor: pointer;"
                >Delete</button>
            </form>
        </div>
    @endorganizer
</x-layouts.app>
