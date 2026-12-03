<?php

namespace App\Http\Controllers\Concerns;

use App\Models\Attachment;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;

trait StoresAttachments
{
    /**
     * Maximum size, in kilobytes, allowed for a single attachment.
     */
    protected int $maxAttachmentKilobytes = 10240;

    /**
     * Validate the uploaded attachments.
     */
    protected function validateAttachments(Request $request): void
    {
        $request->validate([
            'attachments' => ['nullable', 'array'],
            'attachments.*' => ['file', 'max:'.$this->maxAttachmentKilobytes],
        ]);
    }

    /**
     * Store the uploaded attachments on the local disk.
     *
     * @return array<int, Attachment>
     */
    protected function storeAttachments(Request $request, string $ticketId, ?string $messageId = null): array
    {
        /** @var array<int, UploadedFile> $files */
        $files = $request->file('attachments', []);

        $attachments = [];

        foreach ($files as $file) {
            $path = $file->store('attachments', 'local');

            if ($path === false) {
                continue;
            }

            $attachments[] = Attachment::create([
                'ticket_id' => $ticketId,
                'message_id' => $messageId,
                'file_name' => $file->getClientOriginalName(),
                'file_path' => $path,
                'file_size' => (int) $file->getSize(),
                'mime_type' => $file->getMimeType() ?? 'application/octet-stream',
                'file_extension' => $file->extension() ?? $file->getClientOriginalExtension(),
            ]);
        }

        return $attachments;
    }
}
