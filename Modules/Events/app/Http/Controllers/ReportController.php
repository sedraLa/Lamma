<?php

namespace Modules\Events\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Modules\Communities\Models\Community;
use Modules\Communities\Models\CommunityMembership;
use Modules\Events\Http\Requests\StoreReportRequest;
use Modules\Events\Models\Comment;
use Modules\Events\Models\Event;
use Modules\Events\Models\Report;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $communityIds = CommunityMembership::where('user_id', $request->user()->id)
            ->where('role', 'organizer')
            ->where('status', 'active')
            ->pluck('community_id');

        $eventIds = Event::whereIn('community_id', $communityIds)->pluck('id');

        $reports = Report::with(['reporter', 'reportable'])
            ->where(function ($q) use ($communityIds, $eventIds) {
                $q->where(function ($q2) use ($communityIds) {
                    $q2->where('reportable_type', Community::class)
                        ->whereIn('reportable_id', $communityIds);
                })->orWhere(function ($q2) use ($eventIds) {
                    $q2->where('reportable_type', Event::class)
                        ->whereIn('reportable_id', $eventIds);
                })->orWhere(function ($q2) use ($eventIds) {
                    $commentIds = Comment::whereIn('commentable_id', $eventIds)
                        ->where('commentable_type', Event::class)
                        ->pluck('id');

                    $q2->where('reportable_type', Comment::class)
                        ->whereIn('reportable_id', $commentIds);
                });
            })
            ->latest()
            ->paginate(20);

        return view('events::reports.index', compact('reports'));
    }

    public function storeForEvent(StoreReportRequest $request, Event $event)
    {
        $this->createReport($event, $request);

        return redirect()
            ->route('events.show', $event)
            ->with('success', 'Report submitted.');
    }

    public function storeForCommunity(StoreReportRequest $request, Community $community)
    {
        $this->createReport($community, $request);

        return redirect()
            ->route('communities.show', $community)
            ->with('success', 'Report submitted.');
    }

    public function storeForComment(StoreReportRequest $request, Comment $comment)
    {
        $this->createReport($comment, $request);

        return back()->with('success', 'Report submitted.');
    }

    public function review(Request $request, Report $report)
    {
        Gate::authorize('review', $report);

        $request->validate([
            'decision' => ['required', 'in:reviewed,rejected'],
        ]);

        $report->update([
            'status'      => $request->decision,
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
        ]);

        return back()->with('success', 'Report ' . $request->decision . '.');
    }

    private function createReport(object $reportable, StoreReportRequest $request): void
    {
        $existing = $reportable->reports()
            ->where('user_id', $request->user()->id)
            ->where('status', 'pending')
            ->exists();

        if ($existing) {
            return;
        }

        $reportable->reports()->create([
            'user_id' => $request->user()->id,
            'reason'  => $request->reason,
        ]);
    }
}
