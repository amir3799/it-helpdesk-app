<x-layouts::app :title="__('Create user')">
    <div class="flex h-full w-full flex-1 flex-col gap-6 rounded-xl p-6">
        <flux:heading size="xl">{{ __('Create user') }}</flux:heading>

        @include('users.partials.form', [
            'action' => route('users.store'),
            'method' => 'POST',
            'user' => null,
            'roles' => $roles,
            'organizations' => $organizations,
        ])
    </div>
</x-layouts::app>
