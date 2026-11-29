<form method="POST" action="{{ $action }}" class="flex max-w-xl flex-col gap-6">
    @csrf
    @method($method)

    <flux:input
        name="name"
        :label="__('Name')"
        :value="old('name', $status?->name)"
        required
    />

    <div class="flex items-center gap-4">
        <flux:button
            type="submit"
            variant="primary"
            :class="$status === null ? '!bg-emerald-600 !text-white hover:!bg-emerald-500 cursor-pointer' : '!bg-emerald-600 !text-white hover:!bg-emerald-500 cursor-pointer'"
        >
            {{ $status === null ? __('Create status') : __('Save changes') }}
        </flux:button>
        <flux:link :href="route('statuses.index')">{{ __('Cancel') }}</flux:link>
    </div>
</form>
