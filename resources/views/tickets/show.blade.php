<x-layouts::app :title="$ticket->subject">
    <div class="flex h-full w-full flex-1 flex-col gap-6 rounded-xl p-6">
        <div class="flex items-center gap-4">
            <flux:heading size="xl">{{ $ticket->subject }}</flux:heading>
            <flux:link :href="route('tickets.edit', $ticket)">{{ __('Edit') }}</flux:link>
            <flux:link :href="route('tickets.index')">{{ __('Back to tickets') }}</flux:link>
        </div>

        <dl class="max-w-2xl divide-y divide-zinc-200 rounded-xl border border-zinc-200">
            <div class="px-4 py-3">
                <dt class="text-sm text-zinc-500">{{ __('Subject') }}</dt>
                <dd class="mt-1 text-sm font-medium">{{ $ticket->subject }}</dd>
            </div>
            <div class="px-4 py-3">
                <dt class="text-sm text-zinc-500">{{ __('Requester') }}</dt>
                <dd class="mt-1 text-sm font-medium">{{ $ticket->requester?->name }}</dd>
            </div>
            <div class="px-4 py-3">
                <dt class="text-sm text-zinc-500">{{ __('Assignee') }}</dt>
                <dd class="mt-1 text-sm font-medium">{{ $ticket->assignee?->name }}</dd>
            </div>
            <div class="px-4 py-3">
                <dt class="text-sm text-zinc-500">{{ __('Organization') }}</dt>
                <dd class="mt-1 text-sm font-medium">{{ $ticket->organization?->name ?? '—' }}</dd>
            </div>
            <div class="px-4 py-3">
                <dt class="text-sm text-zinc-500">{{ __('Group') }}</dt>
                <dd class="mt-1 text-sm font-medium">{{ $ticket->group?->name ?? '—' }}</dd>
            </div>
            <div class="px-4 py-3">
                <dt class="text-sm text-zinc-500">{{ __('Status') }}</dt>
                <dd class="mt-1 text-sm font-medium">
                    <x-status-badge :status="$ticket->statusRecord?->name" />
                </dd>
            </div>
        </dl>

        <form method="POST" action="{{ route('tickets.destroy', $ticket) }}" class="w-fit">
            @csrf
            @method('DELETE')
            <flux:button type="submit" variant="danger" class="cursor-pointer">{{ __('Delete ticket') }}</flux:button>
        </form>
    </div>
</x-layouts::app>
