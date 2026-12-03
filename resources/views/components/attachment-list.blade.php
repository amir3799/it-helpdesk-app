@props(['attachments'])

@if ($attachments->isNotEmpty())
    @php
        $imageAttachments = $attachments->filter(fn ($attachment) => $attachment->isImage());
        $fileAttachments = $attachments->reject(fn ($attachment) => $attachment->isImage());
    @endphp

    @if ($imageAttachments->isNotEmpty())
        <div class="mt-3 grid max-w-full grid-cols-1 gap-3 sm:grid-cols-2">
            @foreach ($imageAttachments as $attachment)
                <a href="{{ route('attachments.inline', $attachment) }}" target="_blank" rel="noopener noreferrer" class="block min-w-0 overflow-hidden rounded-lg border border-zinc-200 dark:border-zinc-700">
                    <img
                        src="{{ route('attachments.inline', $attachment) }}"
                        alt="{{ $attachment->file_name }}"
                        class="block h-auto max-h-80 w-full max-w-full object-contain bg-zinc-50 dark:bg-zinc-900"
                        loading="lazy"
                    >
                    <div class="truncate border-t border-zinc-200 px-3 py-2 text-xs text-zinc-500 dark:border-zinc-700 dark:text-zinc-400">
                        {{ $attachment->file_name }}
                    </div>
                </a>
            @endforeach
        </div>
    @endif

    @if ($fileAttachments->isNotEmpty())
        <ul class="mt-3 flex flex-col gap-2">
            @foreach ($fileAttachments as $attachment)
                <li class="flex min-w-0 items-center justify-between gap-3 rounded-lg border border-zinc-200 px-3 py-2 text-sm dark:border-zinc-700">
                    <span class="min-w-0 flex-1 truncate text-zinc-700 dark:text-zinc-200">{{ $attachment->file_name }}</span>
                    <div class="flex shrink-0 items-center gap-3 text-xs text-zinc-500 dark:text-zinc-400">
                        <span>{{ \Illuminate\Support\Number::fileSize($attachment->file_size) }}</span>
                        <flux:link :href="route('attachments.download', $attachment)">{{ __('Download') }}</flux:link>
                    </div>
                </li>
            @endforeach
        </ul>
    @endif
@endif
