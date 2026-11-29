<x-layouts::app :title="__('Edit ticket')">
    <div class="flex h-full w-full flex-1 flex-col gap-6 rounded-xl p-6">
        <flux:heading size="xl">{{ __('Edit ticket') }}</flux:heading>

        @include('tickets.partials.form', [
            'action' => route('tickets.update', $ticket),
            'method' => 'PUT',
            'ticket' => $ticket,
            'users' => $users,
            'organizations' => $organizations,
            'groups' => $groups,
            'statuses' => $statuses,
        ])
    </div>
</x-layouts::app>
