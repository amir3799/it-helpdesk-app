<x-layouts::app :title="__('Tickets')">
    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl p-6">
        @if (session('status'))
            <div class="rounded-lg bg-green-50 px-4 py-3 text-sm text-green-800 dark:bg-green-950 dark:text-green-200">
                {{ session('status') }}
            </div>
        @endif

        <div class="flex items-center justify-between">
            <flux:heading size="xl">{{ __('Tickets') }}</flux:heading>
            <a href="{{ route('tickets.create') }}" class="inline-flex items-center rounded-lg bg-zinc-900 px-4 py-2 text-sm font-medium text-white transition hover:bg-zinc-700 focus:outline-none focus:ring-2 focus:ring-zinc-500 focus:ring-offset-2 dark:bg-zinc-200 dark:text-zinc-900 dark:hover:bg-zinc-300 dark:focus:ring-zinc-400 dark:focus:ring-offset-zinc-950" wire:navigate>
                {{ __('New ticket') }}
            </a>
        </div>

        @if (isset($tickets))
            <section class="space-y-4">
                <flux:heading size="lg">{{ __('My Tickets') }}</flux:heading>
                @include('tickets.partials.table', ['tickets' => $tickets])
            </section>
        @else
            <section class="space-y-4">
                <flux:heading size="lg">{{ __('My Tickets') }}</flux:heading>
                @include('tickets.partials.table', ['tickets' => $myTickets])
            </section>

            <section class="space-y-4">
                <flux:heading size="lg">{{ __('Other Tickets') }}</flux:heading>
                @include('tickets.partials.table', ['tickets' => $otherTickets])
            </section>
        @endif
    </div>
</x-layouts::app>
