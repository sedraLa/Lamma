<?php

namespace Modules\Events\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Gate;
use Modules\Communities\Models\Community;
use Modules\Events\Http\Requests\StoreCommentRequest;
use Modules\Events\Http\Requests\UpdateCommentRequest;
use Modules\Events\Models\Comment;
use Modules\Events\Models\Event;

class CommentController extends Controller
{
    public function storeForEvent(StoreCommentRequest $request, Event $event)
    {
        $event->comments()->create([
            'user_id' => $request->user()->id,
            'body'    => $request->body,
        ]);

        return redirect()
            ->route('events.show', $event)
            ->with('success', 'Comment posted.');
    }

    public function storeForCommunity(StoreCommentRequest $request, Community $community)
    {
        $community->comments()->create([
            'user_id' => $request->user()->id,
            'body'    => $request->body,
        ]);

        return redirect()
            ->route('communities.show', $community)
            ->with('success', 'Comment posted.');
    }

    public function update(UpdateCommentRequest $request, Comment $comment)
    {
        Gate::authorize('update', $comment);

        $comment->update(['body' => $request->body]);

        return back()->with('success', 'Comment updated.');
    }

    public function destroy(Comment $comment)
    {
        Gate::authorize('delete', $comment);

        $back = $this->redirectBackFromComment($comment);

        $comment->delete();

        return redirect($back)->with('success', 'Comment deleted.');
    }

    private function redirectBackFromComment(Comment $comment): string
    {
        $parent = $comment->commentable;

        if ($parent instanceof Event) {
            return route('events.show', $parent);
        }

        if ($parent instanceof Community) {
            return route('communities.show', $parent);
        }

        return route('events.index');
    }
}
