<x-layouts::app :title="__('Edit message')">
    <div class="flex h-full w-full flex-1 flex-col gap-6 rounded-xl p-6">
        <flux:heading size="xl">{{ __('Edit message') }}</flux:heading>

        @include('messages.partials.form', [
            'action' => route('messages.update', $message),
            'method' => 'PUT',
            'message' => $message,
            'tickets' => $tickets,
            'users' => $users,
            'categories' => $categories,
        ])
    </div>
</x-layouts::app>
