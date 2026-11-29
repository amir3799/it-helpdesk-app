<x-layouts::app :title="__('Create ticket event')">
    <div class="flex h-full w-full flex-1 flex-col gap-6 rounded-xl p-6">
        <flux:heading size="xl">{{ __('Create ticket event') }}</flux:heading>

        @include('ticket-events.partials.form', [
            'action' => route('ticket-events.store'),
            'method' => 'POST',
            'ticketEvents' => null,
            'tickets' => $tickets,
            'users' => $users,
        ])
    </div>
</x-layouts::app>
