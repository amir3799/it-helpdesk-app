<x-layouts::app :title="__('Edit status')">
    <div class="flex h-full w-full flex-1 flex-col gap-6 rounded-xl p-6">
        <flux:heading size="xl">{{ __('Edit status') }}</flux:heading>

        @include('statuses.partials.form', [
            'action' => route('statuses.update', $status),
            'method' => 'PUT',
            'status' => $status,
        ])
    </div>
</x-layouts::app>
