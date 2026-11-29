<x-layouts::app :title="__('Create status')">
    <div class="flex h-full w-full flex-1 flex-col gap-6 rounded-xl p-6">
        <flux:heading size="xl">{{ __('Create status') }}</flux:heading>

        @include('statuses.partials.form', [
            'action' => route('statuses.store'),
            'method' => 'POST',
            'status' => null,
        ])
    </div>
</x-layouts::app>
