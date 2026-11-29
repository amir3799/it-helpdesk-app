<x-layouts::app :title="__('Edit ticket event')">
    <div class="flex h-full w-full flex-1 flex-col gap-6 rounded-xl p-6">
        <flux:heading size="xl">{{ __('Edit ticket event') }}</flux:heading>

        @include('ticket-events.partials.form', [
            'action' => route('ticket-events.update', $ticketEvents),
            'method' => 'PUT',
            'ticketEvents' => $ticketEvents,
            'tickets' => $tickets,
            'users' => $users,
        ])
    </div>
</x-layouts::app>
