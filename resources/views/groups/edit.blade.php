<x-layouts::app :title="__('Edit group')">
    <div class="flex h-full w-full flex-1 flex-col gap-6 rounded-xl p-6">
        <flux:heading size="xl">{{ __('Edit group') }}</flux:heading>

        @include('groups.partials.form', [
            'action' => route('groups.update', $group),
            'method' => 'PUT',
            'group' => $group,
        ])
    </div>
</x-layouts::app>
