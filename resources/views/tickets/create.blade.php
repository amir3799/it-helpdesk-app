<x-layouts::app :title="__('Create ticket')">
    <div class="flex h-full w-full flex-1 flex-col gap-6 rounded-xl p-6">
        <flux:heading size="xl">{{ __('Create ticket') }}</flux:heading>

        @include('tickets.partials.form', [
            'action' => route('tickets.store'),
            'method' => 'POST',
            'ticket' => null,
            'users' => $users,
            'organizations' => $organizations,
            'groups' => $groups,
            'statuses' => $statuses,
        ])
    </div>
</x-layouts::app>
