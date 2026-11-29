<form method="POST" action="{{ $action }}" class="flex max-w-xl flex-col gap-6">
    @csrf
    @method($method)

    <flux:input
        name="name"
        :label="__('Name')"
        :value="old('name', $organization?->name)"
        required
    />

    <flux:checkbox
        name="share_tickets"
        :label="__('Share tickets')"
        :checked="old('share_tickets', $organization?->share_tickets ?? false)"
    />

    <div class="flex items-center gap-4">
        <flux:button
            type="submit"
            variant="primary"
            :class="$organization === null ? '!bg-emerald-600 !text-white hover:!bg-emerald-500 cursor-pointer' : '!bg-emerald-600 !text-white hover:!bg-emerald-500 cursor-pointer'"
        >
            {{ $organization === null ? __('Create organization') : __('Save changes') }}
        </flux:button>
        <flux:link :href="route('organizations.index')">{{ __('Cancel') }}</flux:link>
    </div>
</form>
