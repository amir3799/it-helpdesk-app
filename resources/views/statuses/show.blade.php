<x-layouts::app :title="$status->name">
    <div class="flex h-full w-full flex-1 flex-col gap-6 rounded-xl p-6">
        <div class="flex items-center gap-4">
            <flux:heading size="xl">{{ $status->name }}</flux:heading>
            <flux:link :href="route('statuses.edit', $status)">{{ __('Edit') }}</flux:link>
            <flux:link :href="route('statuses.index')">{{ __('Back to statuses') }}</flux:link>
        </div>

        <dl class="max-w-xl divide-y divide-zinc-200 dark:divide-zinc-700 rounded-xl border border-zinc-200 dark:border-zinc-700 text-zinc-900 dark:text-zinc-100">
            <div class="px-4 py-3">
                <dt class="text-sm text-zinc-500 dark:text-zinc-400">{{ __('Name') }}</dt>
                <dd class="mt-1 text-sm font-medium">{{ $status->name }}</dd>
            </div>
        </dl>

        <form method="POST" action="{{ route('statuses.destroy', $status) }}" class="w-fit">
            @csrf
            @method('DELETE')
            <flux:button type="submit" variant="danger" class="cursor-pointer">{{ __('Delete status') }}</flux:button>
        </form>
    </div>
</x-layouts::app>
