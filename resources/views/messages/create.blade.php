<x-layouts::app :title="__('Create message')">
    <div class="flex h-full w-full flex-1 flex-col gap-6 rounded-xl p-6">
        <flux:heading size="xl">{{ __('Create message') }}</flux:heading>

        @include('messages.partials.form', [
            'action' => route('messages.store'),
            'method' => 'POST',
            'message' => null,
            'tickets' => $tickets,
            'users' => $users,
            'categories' => $categories,
        ])
    </div>
</x-layouts::app>
