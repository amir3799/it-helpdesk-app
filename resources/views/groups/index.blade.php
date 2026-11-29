<x-layouts::app :title="__('Groups')">
    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl p-6">
        @if (session('status'))
            <div class="rounded-lg bg-green-50 px-4 py-3 text-sm text-green-800">
                {{ session('status') }}
            </div>
        @endif

        <div class="flex items-center justify-between">
            <flux:heading size="xl">{{ __('Groups') }}</flux:heading>
            <a href="{{ route('groups.create') }}" class="inline-flex items-center rounded-lg bg-zinc-900 px-4 py-2 text-sm font-medium text-white transition hover:bg-zinc-700 focus:outline-none focus:ring-2 focus:ring-zinc-500 focus:ring-offset-2" wire:navigate>
                {{ __('New group') }}
            </a>
        </div>

        <div class="overflow-x-auto rounded-xl border border-zinc-200">
            <table class="w-full text-left text-sm">
                <thead class="bg-zinc-50">
                    <tr>
                        <th class="px-4 py-3">{{ __('Name') }}</th>
                        <th class="px-4 py-3">{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($groups as $group)
                        <tr class="border-t border-zinc-200">
                            <td class="px-4 py-3">
                                <flux:link :href="route('groups.show', $group)">{{ $group->name }}</flux:link>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    <flux:link :href="route('groups.edit', $group)">{{ __('Edit') }}</flux:link>
                                    <form method="POST" action="{{ route('groups.destroy', $group) }}">
                                        @csrf
                                        @method('DELETE')
                                        <flux:button type="submit" variant="danger" size="sm" class="cursor-pointer">{{ __('Delete') }}</flux:button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2" class="px-4 py-8 text-center text-zinc-500">{{ __('No groups found.') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $groups->links() }}
    </div>
</x-layouts::app>
