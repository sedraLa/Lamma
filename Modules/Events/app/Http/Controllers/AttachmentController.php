<?php

namespace Modules\Events\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Modules\Events\Http\Requests\StoreAttachmentRequest;
use Modules\Events\Models\Attachment;
use Modules\Events\Models\Comment;
use Modules\Events\Models\Event;

class AttachmentController extends Controller
{
    public function storeForEvent(StoreAttachmentRequest $request, Event $event)
    {
        Gate::authorize('store', [Attachment::class, $event]);

        $this->storeAttachment($request, $event);

        return redirect()
            ->route('events.show', $event)
            ->with('success', 'File attached.');
    }

    public function storeForComment(StoreAttachmentRequest $request, Comment $comment)
    {
        Gate::authorize('store', [Attachment::class, $comment]);

        $this->storeAttachment($request, $comment);

        return back()->with('success', 'File attached.');
    }

    public function destroy(Attachment $attachment)
    {
        Gate::authorize('delete', $attachment);

        Storage::disk('private')->delete($attachment->file_path);

        $attachment->delete();

        return back()->with('success', 'Attachment deleted.');
    }

    public function download(Attachment $attachment)
    {
        Gate::authorize('download', $attachment);

        if (! Storage::disk('private')->exists($attachment->file_path)) {
            abort(404);
        }

        return Storage::disk('private')->download(
            $attachment->file_path,
            $attachment->file_name
        );
    }

    private function storeAttachment(StoreAttachmentRequest $request, object $attachable): void
    {
        $file     = $request->file('file');
        $safeName = Str::uuid() . '.' . $file->getClientOriginalExtension();
        $path     = $file->storeAs('attachments', $safeName, 'private');

        $attachable->attachments()->create([
            'user_id'   => $request->user()->id,
            'file_name' => $file->getClientOriginalName(),
            'file_path' => $path,
            'mime_type' => $file->getMimeType(),
            'file_size' => $file->getSize(),
        ]);
    }
}
