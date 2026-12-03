<x-layouts::app :title="__('Message')">
    <div class="flex h-full w-full flex-1 flex-col gap-6 rounded-xl p-6">
        <div class="flex items-center gap-4">
            <flux:heading size="xl">{{ __('Message') }}</flux:heading>
            <flux:link :href="route('messages.edit', $message)">{{ __('Edit') }}</flux:link>
            <flux:link :href="route('messages.index')">{{ __('Back to messages') }}</flux:link>
        </div>

        <dl class="max-w-2xl divide-y divide-zinc-200 dark:divide-zinc-700 rounded-xl border border-zinc-200 dark:border-zinc-700 text-zinc-900 dark:text-zinc-100">
            <div class="px-4 py-3">
                <dt class="text-sm text-zinc-500 dark:text-zinc-400">{{ __('Body') }}</dt>
                <dd class="mt-1 text-sm font-medium">{{ $message->body }}</dd>
            </div>
            <div class="px-4 py-3">
                <dt class="text-sm text-zinc-500 dark:text-zinc-400">{{ __('Ticket') }}</dt>
                <dd class="mt-1 text-sm font-medium">{{ $message->ticket?->subject }}</dd>
            </div>
            <div class="px-4 py-3">
                <dt class="text-sm text-zinc-500 dark:text-zinc-400">{{ __('Author') }}</dt>
                <dd class="mt-1 text-sm font-medium">{{ $message->author?->name }}</dd>
            </div>
            <div class="px-4 py-3">
                <dt class="text-sm text-zinc-500 dark:text-zinc-400">{{ __('Category') }}</dt>
                <dd class="mt-1 text-sm font-medium">{{ $message->category->value }}</dd>
            </div>
            <div class="px-4 py-3">
                <dt class="text-sm text-zinc-500 dark:text-zinc-400">{{ __('Email message ID') }}</dt>
                <dd class="mt-1 text-sm font-medium">{{ $message->email_message_id }}</dd>
            </div>
        </dl>

        @if ($message->attachments->isNotEmpty())
            <section class="max-w-2xl">
                <flux:heading size="lg">{{ __('Attachments') }}</flux:heading>
                <x-attachment-list :attachments="$message->attachments" />
            </section>
        @endif

        <form method="POST" action="{{ route('messages.destroy', $message) }}" class="w-fit">
            @csrf
            @method('DELETE')
            <flux:button type="submit" variant="danger" class="cursor-pointer">{{ __('Delete message') }}</flux:button>
        </form>
    </div>
</x-layouts::app>
