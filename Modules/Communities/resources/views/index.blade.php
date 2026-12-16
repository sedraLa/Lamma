<x-layouts.app>
    <x-slot:title>Communities</x-slot:title>

    <x-slot:actions>
        @auth
            <a href="{{ route('communities.create') }}">New Community</a>
        @endauth
    </x-slot:actions>

    <h1>Communities</h1>

    @if (session('success'))
        <x-alert type="success" :message="session('success')" />
    @endif

    @if ($communities->isEmpty())
        <p>No communities yet. <a href="{{ route('communities.create') }}">Create the first one.</a></p>
    @else
        <x-pagination-info :paginator="$communities" />
        <ul style="list-style: none; padding: 0;">
            @foreach ($communities as $community)
                <li style="border: 1px solid #ddd; border-radius: 4px; padding: 1rem; margin-bottom: 1rem; background: #fff;">
                    <h2 style="margin: 0 0 0.25rem;">
                        <a href="{{ route('communities.show', $community) }}" style="text-decoration: none; color: #1a1a1a;">
                            {{ $community->name }}
                        </a>
                    </h2>
                    <p style="margin: 0 0 0.5rem; color: #666; font-size: 0.9rem;">{{ $community->city }}</p>
                    @if ($community->description)
                        <p style="margin: 0 0 0.75rem;">{{ $community->description }}</p>
                    @endif
                    <a href="{{ route('communities.show', $community) }}" style="font-size: 0.9rem;">View &rarr;</a>
                </li>
            @endforeach
        </ul>

        {{ $communities->links() }}
    @endif
</x-layouts.app>
