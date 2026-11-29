<x-layouts::app :title="__('Create group')">
    <div class="flex h-full w-full flex-1 flex-col gap-6 rounded-xl p-6">
        <flux:heading size="xl">{{ __('Create group') }}</flux:heading>

        @include('groups.partials.form', [
            'action' => route('groups.store'),
            'method' => 'POST',
            'group' => null,
        ])
    </div>
</x-layouts::app>
