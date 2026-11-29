<x-layouts::app :title="__('Edit user')">
    <div class="flex h-full w-full flex-1 flex-col gap-6 rounded-xl p-6">
        <flux:heading size="xl">{{ __('Edit user') }}</flux:heading>

        @include('users.partials.form', [
            'action' => route('users.update', $user),
            'method' => 'PUT',
            'user' => $user,
            'roles' => $roles,
            'organizations' => $organizations,
        ])
    </div>
</x-layouts::app>
