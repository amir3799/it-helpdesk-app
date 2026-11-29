<x-layouts::app :title="__('Organizations')">
    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl p-6">
        @if (session('status'))
            <div class="rounded-lg bg-green-50 px-4 py-3 text-sm text-green-800">
                {{ session('status') }}
            </div>
        @endif

        <div class="flex items-center justify-between">
            <flux:heading size="xl">{{ __('Organizations') }}</flux:heading>
            <a href="{{ route('organizations.create') }}" class="inline-flex items-center rounded-lg bg-zinc-900 px-4 py-2 text-sm font-medium text-white transition hover:bg-zinc-700 focus:outline-none focus:ring-2 focus:ring-zinc-500 focus:ring-offset-2" wire:navigate>
                {{ __('New organization') }}
            </a>
        </div>

        <div class="overflow-x-auto rounded-xl border border-zinc-500">
            <table class="w-full text-left text-sm text-black">
                <thead class="bg-zinc-50">
                    <tr>
                        <th class="px-4 py-3">{{ __('Name') }}</th>
                        <th class="px-4 py-3">{{ __('Share tickets') }}</th>
                        <th class="px-4 py-3">{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($organizations as $organization)
                        <tr class="border-t border-zinc-500">
                            <td class="px-4 py-3">
                                <flux:link :href="route('organizations.show', $organization)">{{ $organization->name }}</flux:link>
                            </td>
                            <td class="px-4 py-3">{{ $organization->share_tickets ? __('Yes') : __('No') }}</td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    <flux:link :href="route('organizations.edit', $organization)">{{ __('Edit') }}</flux:link>
                                    <form method="POST" action="{{ route('organizations.destroy', $organization) }}">
                                        @csrf
                                        @method('DELETE')
                                        <flux:button type="submit" variant="danger" size="sm" class="cursor-pointer">{{ __('Delete') }}</flux:button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-4 py-8 text-center text-zinc-500">{{ __('No organizations found.') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $organizations->links() }}
    </div>
</x-layouts::app>
