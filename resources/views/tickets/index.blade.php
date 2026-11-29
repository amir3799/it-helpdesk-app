<x-layouts::app :title="__('Tickets')">
    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl p-6">
        @if (session('status'))
            <div class="rounded-lg bg-green-50 px-4 py-3 text-sm text-green-800">
                {{ session('status') }}
            </div>
        @endif

        <div class="flex items-center justify-between">
            <flux:heading size="xl">{{ __('Tickets') }}</flux:heading>
            <a href="{{ route('tickets.create') }}" class="inline-flex items-center rounded-lg bg-zinc-900 px-4 py-2 text-sm font-medium text-white transition hover:bg-zinc-700 focus:outline-none focus:ring-2 focus:ring-zinc-500 focus:ring-offset-2" wire:navigate>
                {{ __('New ticket') }}
            </a>
        </div>

        <div class="overflow-x-auto rounded-xl border border-zinc-200">
            <table class="w-full text-left text-sm">
                <thead class="bg-zinc-50">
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
                        <tr class="border-t border-zinc-200">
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
                                    <form method="POST" action="{{ route('tickets.destroy', $ticket) }}">
                                        @csrf
                                        @method('DELETE')
                                        <flux:button type="submit" variant="danger" size="sm" class="cursor-pointer">{{ __('Delete') }}</flux:button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-zinc-500">{{ __('No tickets found.') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $tickets->links() }}
    </div>
</x-layouts::app>
