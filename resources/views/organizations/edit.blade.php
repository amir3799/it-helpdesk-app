<x-layouts::app :title="__('Edit organization')">
    <div class="flex h-full w-full flex-1 flex-col gap-6 rounded-xl p-6">
        <flux:heading size="xl">{{ __('Edit organization') }}</flux:heading>

        @include('organizations.partials.form', [
            'action' => route('organizations.update', $organization),
            'method' => 'PUT',
            'organization' => $organization,
        ])
    </div>
</x-layouts::app>
