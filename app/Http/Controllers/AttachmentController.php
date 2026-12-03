<?php

namespace App\Http\Controllers;

use App\Models\Attachment;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AttachmentController extends Controller
{
    /**
     * Display the specified image attachment inline.
     */
    public function inline(Attachment $attachment): StreamedResponse
    {
        abort_unless($attachment->isImage(), 404);

        $this->ensureVisible($attachment);

        $disk = Storage::disk('local');

        abort_unless($disk->exists($attachment->file_path), 404);

        return $disk->response($attachment->file_path, $attachment->file_name, [
            'Content-Type' => $attachment->mime_type,
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    /**
     * Download the specified attachment from local storage.
     */
    public function download(Attachment $attachment): StreamedResponse
    {
        $this->ensureVisible($attachment);

        $disk = Storage::disk('local');

        abort_unless($disk->exists($attachment->file_path), 404);

        return $disk->download($attachment->file_path, $attachment->file_name);
    }

    /**
     * Ensure the current user is allowed to see the attachment.
     */
    private function ensureVisible(Attachment $attachment): void
    {
        /** @var User $user */
        $user = Auth::user();

        if ($attachment->message_id !== null) {
            abort_unless($attachment->message?->isVisibleTo($user) ?? false, 403);
        }
    }
}
