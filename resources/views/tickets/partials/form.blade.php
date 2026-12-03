<form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="flex max-w-2xl flex-col gap-6">
    @csrf
    @method($method)

    <flux:input
        name="subject"
        :label="__('Subject')"
        :value="old('subject', $ticket?->subject)"
        required
    />

    <flux:select name="requester_id" :label="__('Requester')" :placeholder="__('Select a user')" required>
        @foreach ($users as $user)
            <option value="{{ $user->id }}" @selected(old('requester_id', $ticket?->requester_id) === $user->id)>{{ $user->name }}</option>
        @endforeach
    </flux:select>

    <flux:select name="assignee_id" :label="__('Assignee')" :placeholder="__('Select a user')" required>
        @foreach ($users as $user)
            <option value="{{ $user->id }}" @selected(old('assignee_id', $ticket?->assignee_id) === $user->id)>{{ $user->name }}</option>
        @endforeach
    </flux:select>

    <flux:select name="organization_id" :label="__('Organization')" :placeholder="__('No organization')">
        @foreach ($organizations as $organization)
            <option value="{{ $organization->id }}" @selected(old('organization_id', $ticket?->organization_id) === $organization->id)>{{ $organization->name }}</option>
        @endforeach
    </flux:select>

    <flux:select name="group_id" :label="__('Group')" :placeholder="__('No group')">
        @foreach ($groups as $group)
            <option value="{{ $group->id }}" @selected(old('group_id', $ticket?->group_id) === $group->id)>{{ $group->name }}</option>
        @endforeach
    </flux:select>

    <flux:select name="status" :label="__('Status')" :placeholder="__('Select a status')" required>
        @foreach ($statuses as $status)
            <option value="{{ $status->id }}" @selected(old('status', $ticket?->status) === $status->id)>{{ $status->name }}</option>
        @endforeach
    </flux:select>

    @if ($ticket === null)
        <div>
            <flux:input type="file" name="attachments[]" :label="__('Attachments')" multiple />
            <flux:error name="attachments.*" />
        </div>
    @endif

    <div class="flex items-center gap-4">
        <flux:button
            type="submit"
            variant="primary"
            :class="$ticket === null ? '!bg-emerald-600 !text-white hover:!bg-emerald-500 cursor-pointer' : '!bg-emerald-600 !text-white hover:!bg-emerald-500 cursor-pointer'"
        >
            {{ $ticket === null ? __('Create ticket') : __('Save changes') }}
        </flux:button>
        <flux:link :href="route('tickets.index')">{{ __('Cancel') }}</flux:link>
    </div>
</form>
