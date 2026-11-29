<x-layouts::app :title="__('Create organization')">
    <div class="flex h-full w-full flex-1 flex-col gap-6 rounded-xl p-6">
        <flux:heading size="xl">{{ __('Create organization') }}</flux:heading>

        @include('organizations.partials.form', [
            'action' => route('organizations.store'),
            'method' => 'POST',
            'organization' => null,
        ])
    </div>
</x-layouts::app>
