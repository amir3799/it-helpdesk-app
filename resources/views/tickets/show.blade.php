<x-layouts::app :title="$ticket->subject">
    <div class="flex h-full w-full flex-1 flex-col gap-6 rounded-xl p-6">
        @if (session('status'))
            <div class="rounded-lg bg-green-50 px-4 py-3 text-sm text-green-800 dark:bg-green-950 dark:text-green-200">
                {{ session('status') }}
            </div>
        @endif

        <div class="flex items-center gap-4">
            <flux:heading size="xl">{{ $ticket->subject }}</flux:heading>
            <flux:link :href="route('tickets.edit', $ticket)">{{ __('Edit') }}</flux:link>
            <flux:link :href="route('tickets.index')">{{ __('Back to tickets') }}</flux:link>
        </div>

        <dl class="max-w-2xl divide-y divide-zinc-200 dark:divide-zinc-700 rounded-xl border border-zinc-200 dark:border-zinc-700 text-zinc-900 dark:text-zinc-100">
            <div class="px-4 py-3">
                <dt class="text-sm text-zinc-500 dark:text-zinc-400">{{ __('Subject') }}</dt>
                <dd class="mt-1 text-sm font-medium">{{ $ticket->subject }}</dd>
            </div>
            <div class="px-4 py-3">
                <dt class="text-sm text-zinc-500 dark:text-zinc-400">{{ __('Requester') }}</dt>
                <dd class="mt-1 text-sm font-medium">{{ $ticket->requester?->name }}</dd>
            </div>
            <div class="px-4 py-3">
                <dt class="text-sm text-zinc-500 dark:text-zinc-400">{{ __('Assignee') }}</dt>
                <dd class="mt-1 text-sm font-medium">{{ $ticket->assignee?->name }}</dd>
            </div>
            <div class="px-4 py-3">
                <dt class="text-sm text-zinc-500 dark:text-zinc-400">{{ __('Organization') }}</dt>
                <dd class="mt-1 text-sm font-medium">{{ $ticket->organization?->name ?? '—' }}</dd>
            </div>
            <div class="px-4 py-3">
                <dt class="text-sm text-zinc-500 dark:text-zinc-400">{{ __('Group') }}</dt>
                <dd class="mt-1 text-sm font-medium">{{ $ticket->group?->name ?? '—' }}</dd>
            </div>
            <div class="px-4 py-3">
                <dt class="text-sm text-zinc-500 dark:text-zinc-400">{{ __('Status') }}</dt>
                <dd class="mt-1 text-sm font-medium">
                    <x-status-badge :status="$ticket->statusRecord?->name" />
                </dd>
            </div>
        </dl>

        @if ($ticket->attachments->isNotEmpty())
            <section class="max-w-3xl">
                <flux:heading size="lg">{{ __('Attachments') }}</flux:heading>
                <x-attachment-carousel :attachments="$ticket->attachments" />
            </section>
        @endif

        <section class="max-w-3xl">
            <div class="flex items-center justify-between gap-4">
                <flux:heading size="lg">{{ __('Conversation') }}</flux:heading>

                <flux:modal.trigger name="reply-to-ticket">
                    <flux:button variant="primary" class="cursor-pointer">{{ __('Reply') }}</flux:button>
                </flux:modal.trigger>
            </div>

            @forelse ($ticket->messages as $message)
                <article
                    x-data="{ editing: {{ $errors->has('body') && old('message_id') === $message->id ? 'true' : 'false' }} }"
                    class="mt-4 rounded-xl border border-zinc-200 p-4 dark:border-zinc-700 dark:text-zinc-100"
                >
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div class="flex items-center gap-2">
                            <span class="text-sm font-medium">{{ $message->author?->name ?? __('Unknown author') }}</span>
                            <span class="rounded-full bg-zinc-100 px-2 py-0.5 text-xs text-zinc-600 dark:bg-zinc-700 dark:text-zinc-200">{{ $message->category->value }}</span>
                            @if ($message->wasEdited())
                                <span class="rounded-full bg-amber-100 px-2 py-0.5 text-xs text-amber-700 dark:bg-amber-900 dark:text-amber-200">{{ __('edited') }}</span>
                            @endif
                        </div>
                        <div class="flex items-center gap-3">
                            @if ($message->author_id === auth()->id())
                                <flux:button variant="ghost" size="sm" class="cursor-pointer" x-on:click="editing = true">
                                    {{ __('Edit') }}
                                </flux:button>
                            @endif
                            <time class="text-xs text-zinc-500 dark:text-zinc-400" datetime="{{ $message->created_at?->toIso8601String() }}">
                                {{ $message->created_at?->format('M j, Y g:i A') }}
                            </time>
                        </div>
                    </div>
                    <p x-show="! editing" class="mt-3 whitespace-pre-wrap text-sm text-zinc-700 dark:text-zinc-200">{{ $message->body }}</p>

                    <x-attachment-list :attachments="$message->attachments" />

                    @if ($message->author_id === auth()->id())
                        <form x-show="editing" method="POST" action="{{ route('tickets.messages.update', [$ticket, $message]) }}" class="mt-3 space-y-4">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="message_id" value="{{ $message->id }}">

                            <flux:textarea name="body" :label="__('Message')" rows="5" required>{{ old('body', $message->body) }}</flux:textarea>
                            <flux:error name="body" />

                            <div class="flex justify-end gap-3">
                                <flux:button type="button" variant="filled" class="cursor-pointer" x-on:click="editing = false">
                                    {{ __('Cancel') }}
                                </flux:button>
                                <flux:button type="submit" variant="primary" class="cursor-pointer">
                                    {{ __('Save changes') }}
                                </flux:button>
                            </div>
                        </form>
                    @endif
                </article>
            @empty
                <p class="mt-4 rounded-xl border border-zinc-200 p-4 text-sm text-zinc-500 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-400">{{ __('No messages yet.') }}</p>
            @endforelse
        </section>

        <flux:modal name="reply-to-ticket" class="max-w-lg dark:bg-zinc-800!" :show="$errors->isNotEmpty()">
            <form method="POST" action="{{ route('tickets.messages.store', $ticket) }}" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <flux:heading size="lg">{{ __('Reply to ticket') }}</flux:heading>

                <div>
                    <flux:select name="category" :label="__('Category')" required>
                        @foreach ($categories as $category)
                            <option value="{{ $category->value }}" @selected(old('category', $defaultCategory) === $category->value)>
                                {{ $category->value }}
                            </option>
                        @endforeach
                    </flux:select>
                    <flux:error name="category" />
                </div>

                <div>
                    <flux:textarea name="body" :label="__('Message')" rows="5" required>{{ old('body') }}</flux:textarea>
                    <flux:error name="body" />
                </div>

                <div>
                    <flux:input type="file" name="attachments[]" :label="__('Attachments')" multiple />
                    <flux:error name="attachments.*" />
                </div>

                <div class="flex justify-end gap-3">
                    <flux:modal.close>
                        <flux:button variant="filled" class="cursor-pointer">{{ __('Cancel') }}</flux:button>
                    </flux:modal.close>
                    <flux:button type="submit" variant="primary" class="cursor-pointer">{{ __('Save reply') }}</flux:button>
                </div>
            </form>
        </flux:modal>

        @unless (auth()->user()?->isCustomer())
            <form method="POST" action="{{ route('tickets.destroy', $ticket) }}" class="w-fit">
                @csrf
                @method('DELETE')
                <flux:button type="submit" variant="danger" class="cursor-pointer">{{ __('Delete ticket') }}</flux:button>
            </form>
        @endunless
    </div>
</x-layouts::app>
