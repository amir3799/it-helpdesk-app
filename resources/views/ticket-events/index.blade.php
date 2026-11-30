<x-layouts::app :title="__('Ticket events')">
    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl p-6">
        @if (session('status'))
            <div class="rounded-lg bg-green-50 px-4 py-3 text-sm text-green-800 dark:bg-green-950 dark:text-green-200">
                {{ session('status') }}
            </div>
        @endif

        <div class="flex items-center justify-between">
            <flux:heading size="xl">{{ __('Ticket events') }}</flux:heading>
            <a href="{{ route('ticket-events.create') }}" class="inline-flex items-center rounded-lg bg-zinc-900 px-4 py-2 text-sm font-medium text-white transition hover:bg-zinc-700 focus:outline-none focus:ring-2 focus:ring-zinc-500 focus:ring-offset-2 dark:bg-zinc-200 dark:text-zinc-900 dark:hover:bg-zinc-300 dark:focus:ring-zinc-400 dark:focus:ring-offset-zinc-950" wire:navigate>
                {{ __('New ticket event') }}
            </a>
        </div>

        <div class="overflow-x-auto rounded-xl border border-zinc-200 dark:border-zinc-700">
            <table class="w-full text-left text-sm text-zinc-900 dark:text-zinc-100">
                <thead class="bg-zinc-50 dark:bg-zinc-800">
                    <tr>
                        <th class="px-4 py-3">{{ __('Ticket') }}</th>
                        <th class="px-4 py-3">{{ __('Actor') }}</th>
                        <th class="px-4 py-3">{{ __('Field') }}</th>
                        <th class="px-4 py-3">{{ __('Old value') }}</th>
                        <th class="px-4 py-3">{{ __('New value') }}</th>
                        <th class="px-4 py-3">{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($ticketEvents as $ticketEvent)
                        <tr class="border-t border-zinc-200 dark:border-zinc-700">
                            <td class="px-4 py-3">
                                <flux:link :href="route('ticket-events.show', $ticketEvent)">{{ $ticketEvent->ticket?->subject }}</flux:link>
                            </td>
                            <td class="px-4 py-3">{{ $ticketEvent->actor?->name }}</td>
                            <td class="px-4 py-3">{{ $ticketEvent->field }}</td>
                            <td class="px-4 py-3">
                                @if ($ticketEvent->field === 'status')
                                    <x-status-badge :status="$ticketEvent->old_value" />
                                @else
                                    {{ $ticketEvent->old_value }}
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                @if ($ticketEvent->field === 'status')
                                    <x-status-badge :status="$ticketEvent->new_value" />
                                @else
                                    {{ $ticketEvent->new_value }}
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    <flux:link :href="route('ticket-events.edit', $ticketEvent)">{{ __('Edit') }}</flux:link>
                                    <form method="POST" action="{{ route('ticket-events.destroy', $ticketEvent) }}">
                                        @csrf
                                        @method('DELETE')
                                        <flux:button type="submit" variant="danger" size="sm" class="cursor-pointer">{{ __('Delete') }}</flux:button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-zinc-500 dark:text-zinc-400">{{ __('No ticket events found.') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $ticketEvents->links() }}
    </div>
</x-layouts::app>
