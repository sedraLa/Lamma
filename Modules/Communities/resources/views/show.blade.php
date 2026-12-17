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

    @auth
        <div style="margin-top: 2.5rem; border-top: 1px solid #e0e0e0; padding-top: 1.5rem;">
            <h2 style="margin: 0 0 1rem;">Comments</h2>

            @if ($community->comments->isNotEmpty())
                @foreach ($community->comments as $comment)
                    <div style="background:#fff;border:1px solid #ddd;border-radius:4px;padding:0.75rem;margin-bottom:0.75rem;">
                        <p style="margin:0 0 0.4rem;font-size:0.8rem;color:#888;">
                            {{ $comment->user->name }} &middot; {{ $comment->created_at->diffForHumans() }}
                        </p>
                        <p style="margin:0;">{{ $comment->body }}</p>
                        @if (auth()->id() === $comment->user_id)
                            <div style="margin-top:0.5rem;display:flex;gap:0.5rem;flex-wrap:wrap;align-items:flex-start;">
                                <form method="POST" action="{{ route('comments.update', $comment) }}"
                                      style="display:flex;gap:0.4rem;align-items:flex-start;flex:1;min-width:200px;">
                                    @csrf @method('PATCH')
                                    <textarea name="body" rows="2" required minlength="1"
                                        style="flex:1;padding:0.3rem;font-size:0.8rem;border:1px solid #ccc;border-radius:4px;resize:vertical;">{{ $comment->body }}</textarea>
                                    <button type="submit"
                                        style="padding:0.3rem 0.6rem;background:#1a1a1a;color:#fff;border:none;border-radius:4px;cursor:pointer;font-size:0.8rem;white-space:nowrap;">
                                        Save
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('comments.destroy', $comment) }}" style="display:inline;">
                                    @csrf @method('DELETE')
                                    <button type="submit"
                                        style="padding:0.3rem 0.6rem;background:none;border:1px solid #c0392b;color:#c0392b;border-radius:4px;cursor:pointer;font-size:0.8rem;">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        @endif
                    </div>
                @endforeach
            @else
                <p style="color:#888;font-size:0.875rem;">No comments yet.</p>
            @endif

            <form method="POST" action="{{ route('communities.comments.store', $community) }}" style="margin-top:1rem;">
                @csrf
                <x-form-field label="Add a comment" name="body" type="textarea" :required="true" rows="3" />
                <button type="submit" style="padding:0.4rem 1rem;background:#1a1a1a;color:#fff;border:none;border-radius:4px;cursor:pointer;font-size:0.875rem;">
                    Post Comment
                </button>
            </form>
        </div>

        <div style="margin-top: 1.5rem; border-top: 1px solid #e0e0e0; padding-top: 1rem;">
            <details style="font-size:0.875rem;">
                <summary style="cursor:pointer;color:#888;">Report this community</summary>
                <form method="POST" action="{{ route('communities.reports.store', $community) }}" style="margin-top:0.5rem;">
                    @csrf
                    <x-form-field label="Reason" name="reason" type="textarea" :required="true" rows="2" />
                    <button type="submit" style="padding:0.4rem 0.9rem;background:#6b7280;color:#fff;border:none;border-radius:4px;cursor:pointer;font-size:0.875rem;">
                        Submit Report
                    </button>
                </form>
            </details>
        </div>
    @endauth
</x-layouts.app>
