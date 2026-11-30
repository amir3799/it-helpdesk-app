<x-layouts::app :title="__('Ticket event')">
    <div class="flex h-full w-full flex-1 flex-col gap-6 rounded-xl p-6">
        <div class="flex items-center gap-4">
            <flux:heading size="xl">{{ __('Ticket event') }}</flux:heading>
            <flux:link :href="route('ticket-events.edit', $ticketEvents)">{{ __('Edit') }}</flux:link>
            <flux:link :href="route('ticket-events.index')">{{ __('Back to ticket events') }}</flux:link>
        </div>

        <dl class="max-w-2xl divide-y divide-zinc-200 dark:divide-zinc-700 rounded-xl border border-zinc-200 dark:border-zinc-700 text-zinc-900 dark:text-zinc-100">
            <div class="px-4 py-3">
                <dt class="text-sm text-zinc-500 dark:text-zinc-400">{{ __('Ticket') }}</dt>
                <dd class="mt-1 text-sm font-medium">{{ $ticketEvents->ticket?->subject }}</dd>
            </div>
            <div class="px-4 py-3">
                <dt class="text-sm text-zinc-500 dark:text-zinc-400">{{ __('Actor') }}</dt>
                <dd class="mt-1 text-sm font-medium">{{ $ticketEvents->actor?->name }}</dd>
            </div>
            <div class="px-4 py-3">
                <dt class="text-sm text-zinc-500 dark:text-zinc-400">{{ __('Field') }}</dt>
                <dd class="mt-1 text-sm font-medium">{{ $ticketEvents->field }}</dd>
            </div>
            <div class="px-4 py-3">
                <dt class="text-sm text-zinc-500 dark:text-zinc-400">{{ __('Old value') }}</dt>
                <dd class="mt-1 text-sm font-medium">
                    @if ($ticketEvents->field === 'status')
                        <x-status-badge :status="$ticketEvents->old_value" />
                    @else
                        {{ $ticketEvents->old_value }}
                    @endif
                </dd>
            </div>
            <div class="px-4 py-3">
                <dt class="text-sm text-zinc-500 dark:text-zinc-400">{{ __('New value') }}</dt>
                <dd class="mt-1 text-sm font-medium">
                    @if ($ticketEvents->field === 'status')
                        <x-status-badge :status="$ticketEvents->new_value" />
                    @else
                        {{ $ticketEvents->new_value }}
                    @endif
                </dd>
            </div>
        </dl>

        <form method="POST" action="{{ route('ticket-events.destroy', $ticketEvents) }}" class="w-fit">
            @csrf
            @method('DELETE')
            <flux:button type="submit" variant="danger" class="cursor-pointer">{{ __('Delete ticket event') }}</flux:button>
        </form>
    </div>
</x-layouts::app>
