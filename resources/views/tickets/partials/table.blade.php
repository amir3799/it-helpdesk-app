<div class="overflow-x-auto rounded-xl border border-zinc-200 dark:border-zinc-700">
    <table class="w-full text-left text-sm text-zinc-900 dark:text-zinc-100">
        <thead class="bg-zinc-50 dark:bg-zinc-800">
            <tr>
                <th class="px-4 py-3">{{ __('Subject') }}</th>
                <th class="px-4 py-3">{{ __('Requester') }}</th>
                <th class="px-4 py-3">{{ __('Assignee') }}</th>
                <th class="px-4 py-3">{{ __('Organization') }}</th>
                <th class="px-4 py-3">{{ __('Group') }}</th>
                <th class="px-4 py-3">{{ __('Status') }}</th>
                <th class="px-4 py-3">{{ __('Actions') }}</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($tickets as $ticket)
                <tr class="border-t border-zinc-200 dark:border-zinc-700">
                    <td class="px-4 py-3">
                        <flux:link :href="route('tickets.show', $ticket)">{{ $ticket->subject }}</flux:link>
                    </td>
                    <td class="px-4 py-3">{{ $ticket->requester?->name }}</td>
                    <td class="px-4 py-3">{{ $ticket->assignee?->name }}</td>
                    <td class="px-4 py-3">{{ $ticket->organization?->name ?? '—' }}</td>
                    <td class="px-4 py-3">{{ $ticket->group?->name ?? '—' }}</td>
                    <td class="px-4 py-3">
                        <x-status-badge :status="$ticket->statusRecord?->name" />
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-3">
                            <flux:link :href="route('tickets.edit', $ticket)">{{ __('Edit') }}</flux:link>
                            @unless (auth()->user()?->isCustomer())
                                <form method="POST" action="{{ route('tickets.destroy', $ticket) }}">
                                    @csrf
                                    @method('DELETE')
                                    <flux:button type="submit" variant="danger" size="sm" class="cursor-pointer">{{ __('Delete') }}</flux:button>
                                </form>
                            @endunless
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="px-4 py-8 text-center text-zinc-500 dark:text-zinc-400">{{ __('No tickets found.') }}</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{ $tickets->links() }}
