<form method="POST" action="{{ $action }}" class="flex max-w-xl flex-col gap-6">
    @csrf
    @method($method)

    <flux:input
        name="name"
        :label="__('Name')"
        :value="old('name', $user?->name)"
        required
    />

    <flux:input
        name="email"
        type="email"
        :label="__('Email')"
        :value="old('email', $user?->email)"
        required
    />

    <flux:input
        name="password"
        type="password"
        :label="__('Password')"
        @required($user === null)
    />

    @if ($user !== null)
        <flux:text class="text-sm text-zinc-500 dark:text-zinc-400">{{ __('Leave blank to keep the current password.') }}</flux:text>
    @endif

    <flux:select name="role" :label="__('Role')" :placeholder="__('Select a role')" required>
        @foreach ($roles as $role)
            <option value="{{ $role->value }}" @selected(old('role', $user?->role?->value) === $role->value)>{{ $role->name }}</option>
        @endforeach
    </flux:select>

    <flux:select name="organization_id" :label="__('Organization')" :placeholder="__('No organization')">
        @foreach ($organizations as $organization)
            <option value="{{ $organization->id }}" @selected(old('organization_id', $user?->organization_id) === $organization->id)>{{ $organization->name }}</option>
        @endforeach
    </flux:select>

    <div class="flex items-center gap-4">
        <flux:button
            type="submit"
            variant="primary"
            class="!bg-emerald-600 !text-white hover:!bg-emerald-500 cursor-pointer"
        >
            {{ $user === null ? __('Create user') : __('Save changes') }}
        </flux:button>
        <flux:link :href="route('users.index')">{{ __('Cancel') }}</flux:link>
    </div>
</form>
