<x-layouts.app>
    <x-slot:title>{{ $event->title }}</x-slot:title>

    <x-slot:actions>
        @can('update', $event)
            <a href="{{ route('events.edit', $event) }}">Edit</a>
        @endcan
    </x-slot:actions>

    @if (session('success'))
        <x-alert type="success" :message="session('success')" />
    @endif

    <p style="margin-bottom: 0.25rem;">
        <a href="{{ route('events.index') }}">&larr; All Events</a>
    </p>

    <div style="display: flex; align-items: center; gap: 0.75rem; margin: 0.5rem 0 0.25rem;">
        <h1 style="margin: 0;">{{ $event->title }}</h1>
        <x-events::status-badge :status="$event->status" />
    </div>

    <p style="color: #666; margin: 0.25rem 0;">
        @datetime($event->starts_at)
        &mdash;
        @datetime($event->ends_at)
    </p>

    <p style="color: #666; margin: 0.25rem 0; font-size: 0.875rem;">
        {{ $event->community->name }} &middot; {{ $event->category->name }}
    </p>

    <p style="margin: 0.5rem 0; font-size: 0.875rem;">
        @seats($event)
    </p>

    @if ($event->location)
        <p style="margin: 0.5rem 0; font-size: 0.875rem;">
            📍 {{ $event->location }}
        </p>
    @endif

    @if ($event->meeting_url)
        <p style="margin: 0.5rem 0; font-size: 0.875rem;">
            🔗 <a href="{{ $event->meeting_url }}" target="_blank" rel="noopener">Join online</a>
        </p>
    @endif

    @if ($event->cover_image)
        <img
            src="{{ asset('storage/' . $event->cover_image) }}"
            alt="{{ $event->title }}"
            style="margin-top: 1rem; max-width: 100%; height: auto; border-radius: 4px; display: block;"
        >
    @endif

    <div style="margin-top: 1rem; line-height: 1.6;">
        {{ $event->description }}
    </div>

    @can('delete', $event)
        <div style="margin-top: 2rem;">
            <form method="POST" action="{{ route('events.destroy', $event) }}">
                @csrf
                @method('DELETE')
                <button
                    type="submit"
                    onclick="return confirm('Delete this event?')"
                    style="padding: 0.5rem 1rem; background: #c0392b; color: #fff; border: none; border-radius: 4px; cursor: pointer;"
                >Delete</button>
            </form>
        </div>
    @endcan

    @auth
        @php
            $myRegistration = $event->registrations->where('user_id', auth()->id())->first();
        @endphp

        @if (! $myRegistration || $myRegistration->status === 'cancelled')
            @if (in_array($event->status, ['published', 'full']))
                <div style="margin-top: 2rem; padding: 1rem; border: 1px solid #e0e0e0; border-radius: 4px; background: #fff;">
                    <h3 style="margin: 0 0 0.75rem;">Register for this event</h3>
                    <form method="POST" action="{{ route('registrations.store') }}">
                        @csrf
                        <input type="hidden" name="event_id" value="{{ $event->id }}">
                        <button type="submit" style="padding: 0.5rem 1.25rem; background: #1a1a1a; color: #fff; border: none; border-radius: 4px; cursor: pointer;">
                            {{ $event->status === 'full' ? 'Join Waitlist' : 'Register' }}
                        </button>
                    </form>
                </div>
            @endif
        @elseif (in_array($myRegistration->status, ['confirmed', 'waitlisted']))
            <div style="margin-top: 2rem; padding: 1rem; border: 1px solid #e0e0e0; border-radius: 4px; background: #fff;">
                <p style="margin: 0 0 0.5rem;">
                    <strong>Your registration:</strong>
                    <x-events::status-badge :status="$myRegistration->status" />
                    @if ($myRegistration->status === 'waitlisted')
                        <span style="font-size: 0.875rem; color: #666;">(Position {{ $myRegistration->waitlist_position }})</span>
                    @endif
                </p>
                @if ($myRegistration->status === 'confirmed')
                    <p style="margin: 0 0 0.5rem; font-size: 0.875rem; color: #555;">
                        Check-in code: <code style="font-family: monospace; font-weight: bold; letter-spacing: 0.1em;">{{ $myRegistration->check_in_code }}</code>
                    </p>
                @endif
                <form method="POST" action="{{ route('registrations.destroy', $myRegistration) }}">
                    @csrf
                    @method('DELETE')
                    <button
                        type="submit"
                        onclick="return confirm('Cancel your registration?')"
                        style="padding: 0.4rem 1rem; background: #fff; color: #c0392b; border: 1px solid #c0392b; border-radius: 4px; cursor: pointer; font-size: 0.875rem;"
                    >Cancel Registration</button>
                </form>
            </div>
        @elseif ($myRegistration->status === 'attended')
            <div style="margin-top: 2rem; padding: 1rem; border: 1px solid #bbf7d0; border-radius: 4px; background: #dcfce7;">
                <p style="margin: 0; color: #166534;">✓ You attended this event.</p>
            </div>
        @endif

        @can('viewRegistrants', [Modules\Registrations\Models\Registration::class, $event])
            <div style="margin-top: 1.5rem;">
                <a href="{{ route('registrations.registrants', $event) }}" style="font-size: 0.875rem;">
                    View Registrants →
                </a>
            </div>
        @endcan
    @endauth

    @auth
        <div style="margin-top: 2.5rem; border-top: 1px solid #e0e0e0; padding-top: 1.5rem;">
            <h2 style="margin: 0 0 1rem;">Attachments</h2>

            @if ($event->attachments->isNotEmpty())
                <ul style="list-style: none; padding: 0; margin: 0 0 1rem;">
                    @foreach ($event->attachments as $attachment)
                        <li style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 0.5rem; font-size: 0.875rem;">
                            <a href="{{ route('attachments.download', $attachment) }}">{{ $attachment->file_name }}</a>
                            <span style="color: #aaa;">({{ number_format($attachment->file_size / 1024, 1) }} KB)</span>
                            @if (auth()->id() === $attachment->user_id)
                                <form method="POST" action="{{ route('attachments.destroy', $attachment) }}" style="display:inline;">
                                    @csrf @method('DELETE')
                                    <button type="submit" style="background:none;border:none;color:#c0392b;cursor:pointer;font-size:0.8rem;">Delete</button>
                                </form>
                            @endif
                        </li>
                    @endforeach
                </ul>
            @endif

            <form method="POST" action="{{ route('events.attachments.store', $event) }}" enctype="multipart/form-data">
                @csrf
                <input type="file" name="file" required style="font-size: 0.875rem;">
                @error('file') <p style="color:#dc2626;font-size:0.875rem;">{{ $message }}</p> @enderror
                <button type="submit" style="margin-top:0.5rem;padding:0.4rem 0.9rem;background:#1a1a1a;color:#fff;border:none;border-radius:4px;cursor:pointer;font-size:0.875rem;">
                    Attach File
                </button>
            </form>
        </div>

        <div style="margin-top: 2.5rem; border-top: 1px solid #e0e0e0; padding-top: 1.5rem;">
            <h2 style="margin: 0 0 1rem;">Comments</h2>

            @if ($event->comments->isNotEmpty())
                @foreach ($event->comments as $comment)
                    <div style="background:#fff;border:1px solid #ddd;border-radius:4px;padding:0.75rem;margin-bottom:0.75rem;">
                        <p style="margin:0 0 0.4rem;font-size:0.8rem;color:#888;">
                            {{ $comment->user->name }} &middot; {{ $comment->created_at->diffForHumans() }}
                        </p>
                        <p style="margin:0;">{{ $comment->body }}</p>
                        @if ($comment->attachments->isNotEmpty())
                            <p style="margin:0.5rem 0 0;font-size:0.8rem;">
                                📎 @foreach ($comment->attachments as $a)
                                    <a href="{{ route('attachments.download', $a) }}">{{ $a->file_name }}</a>{{ ! $loop->last ? ', ' : '' }}
                                @endforeach
                            </p>
                        @endif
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
                        @auth
                            <form method="POST" action="{{ route('comments.reports.store', $comment) }}" style="margin-top:0.4rem;display:flex;gap:0.4rem;align-items:center;">
                                @csrf
                                <textarea name="reason" rows="1" placeholder="Reason for report (min 10 chars)" required minlength="10" style="font-size:0.8rem;width:220px;padding:0.2rem;border:1px solid #ccc;border-radius:4px;resize:none;"></textarea>
                                <button type="submit" style="background:none;border:none;color:#888;cursor:pointer;font-size:0.8rem;">Report</button>
                            </form>
                        @endauth
                    </div>
                @endforeach
            @else
                <p style="color:#888;font-size:0.875rem;">No comments yet.</p>
            @endif

            <form method="POST" action="{{ route('events.comments.store', $event) }}" style="margin-top:1rem;">
                @csrf
                <x-form-field label="Add a comment" name="body" type="textarea" :required="true" rows="3" />
                <button type="submit" style="padding:0.4rem 1rem;background:#1a1a1a;color:#fff;border:none;border-radius:4px;cursor:pointer;font-size:0.875rem;">
                    Post Comment
                </button>
            </form>
        </div>

        @auth
            <div style="margin-top: 2.5rem; border-top: 1px solid #e0e0e0; padding-top: 1rem;">
                <details style="font-size:0.875rem;">
                    <summary style="cursor:pointer;color:#888;">Report this event</summary>
                    <form method="POST" action="{{ route('events.reports.store', $event) }}" style="margin-top:0.5rem;">
                        @csrf
                        <x-form-field label="Reason" name="reason" type="textarea" :required="true" rows="2" />
                        <button type="submit" style="padding:0.4rem 0.9rem;background:#6b7280;color:#fff;border:none;border-radius:4px;cursor:pointer;font-size:0.875rem;">
                            Submit Report
                        </button>
                    </form>
                </details>
            </div>
        @endauth
    @endauth
</x-layouts.app>