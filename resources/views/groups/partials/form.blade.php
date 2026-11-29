<form method="POST" action="{{ $action }}" class="flex max-w-xl flex-col gap-6">
    @csrf
    @method($method)

    <flux:input
        name="name"
        :label="__('Name')"
        :value="old('name', $group?->name)"
        required
    />

    <div class="flex items-center gap-4">
        <flux:button
            type="submit"
            variant="primary"
            :class="$group === null ? '!bg-emerald-600 !text-white hover:!bg-emerald-500 cursor-pointer' : '!bg-emerald-600 !text-white hover:!bg-emerald-500 cursor-pointer'"
        >
            {{ $group === null ? __('Create group') : __('Save changes') }}
        </flux:button>
        <flux:link :href="route('groups.index')">{{ __('Cancel') }}</flux:link>
    </div>
</form>
