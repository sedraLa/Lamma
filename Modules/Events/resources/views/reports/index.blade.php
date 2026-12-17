<x-layouts.app>
    <x-slot:title>Reports</x-slot:title>

    <h1>Reports</h1>

    @if (session('success'))
        <x-alert type="success" :message="session('success')" />
    @endif

    @if ($reports->isEmpty())
        <p style="color: #888;">No reports found for your communities.</p>
    @else
        <x-pagination-info :paginator="$reports" />

        @foreach ($reports as $report)
            @php
                $reportable = $report->reportable;
                $label = class_basename($reportable ?? 'Unknown');
            @endphp

            <div style="background: #fff; border: 1px solid #ddd; border-radius: 4px; padding: 1rem; margin-bottom: 1rem;">
                <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 1rem;">
                    <div>
                        <p style="margin: 0 0 0.25rem; font-size: 0.8rem; color: #888;">
                            <strong>Type:</strong> {{ $label }}
                            &middot;
                            <strong>By:</strong> {{ $report->reporter->name }}
                            &middot;
                            {{ $report->created_at->diffForHumans() }}
                        </p>

                        @if ($reportable)
                            <p style="margin: 0 0 0.5rem; font-size: 0.875rem;">
                                @if ($reportable instanceof \Modules\Events\Models\Event)
                                    <a href="{{ route('events.show', $reportable) }}">{{ $reportable->title }}</a>
                                @elseif ($reportable instanceof \Modules\Communities\Models\Community)
                                    <a href="{{ route('communities.show', $reportable) }}">{{ $reportable->name }}</a>
                                @elseif ($reportable instanceof \Modules\Events\Models\Comment)
                                    Comment: &ldquo;{{ Str::limit($reportable->body, 80) }}&rdquo;
                                @endif
                            </p>
                        @else
                            <p style="margin: 0 0 0.5rem; font-size: 0.875rem; color: #aaa;">[Content deleted]</p>
                        @endif

                        <p style="margin: 0; font-size: 0.875rem;"><strong>Reason:</strong> {{ $report->reason }}</p>
                    </div>

                    <div style="text-align: right; min-width: 140px;">
                        @if ($report->status === 'pending')
                            <x-events::status-badge status="draft" />
                            <span style="font-size: 0.75rem; color: #888; display: block; margin-top: 0.25rem;">Pending</span>
                        @else
                            <x-events::status-badge :status="$report->status === 'reviewed' ? 'published' : 'cancelled'" />
                            <span style="font-size: 0.75rem; color: #888; display: block; margin-top: 0.25rem;">
                                {{ ucfirst($report->status) }} by {{ $report->reviewer?->name }}
                            </span>
                        @endif
                    </div>
                </div>

                @if ($report->status === 'pending')
                    @can('review', $report)
                        <div style="margin-top: 0.75rem; display: flex; gap: 0.5rem;">
                            <form method="POST" action="{{ route('reports.review', $report) }}">
                                @csrf @method('PATCH')
                                <input type="hidden" name="decision" value="reviewed">
                                <button type="submit" style="padding: 0.3rem 0.8rem; background: #16a34a; color: #fff; border: none; border-radius: 4px; cursor: pointer; font-size: 0.8rem;">
                                    Mark Reviewed
                                </button>
                            </form>
                            <form method="POST" action="{{ route('reports.review', $report) }}">
                                @csrf @method('PATCH')
                                <input type="hidden" name="decision" value="rejected">
                                <button type="submit" style="padding: 0.3rem 0.8rem; background: #dc2626; color: #fff; border: none; border-radius: 4px; cursor: pointer; font-size: 0.8rem;">
                                    Reject
                                </button>
                            </form>
                        </div>
                    @endcan
                @endif
            </div>
        @endforeach

        <div style="margin-top: 1rem;">
            {{ $reports->links() }}
        </div>
    @endif
</x-layouts.app>
