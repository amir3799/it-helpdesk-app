<form method="POST" action="{{ $action }}" class="flex max-w-2xl flex-col gap-6">
    @csrf
    @method($method)

    <flux:select name="ticket_id" :label="__('Ticket')" :placeholder="__('Select a ticket')" required>
        @foreach ($tickets as $ticket)
            <option value="{{ $ticket->id }}" @selected(old('ticket_id', $ticketEvents?->ticket_id) === $ticket->id)>{{ $ticket->subject }}</option>
        @endforeach
    </flux:select>

    <flux:select name="actor_id" :label="__('Actor')" :placeholder="__('Select an actor')" required>
        @foreach ($users as $user)
            <option value="{{ $user->id }}" @selected(old('actor_id', $ticketEvents?->actor_id) === $user->id)>{{ $user->name }}</option>
        @endforeach
    </flux:select>

    <flux:input
        name="field"
        :label="__('Field')"
        :value="old('field', $ticketEvents?->field)"
        required
    />

    <flux:input
        name="old_value"
        :label="__('Old value')"
        :value="old('old_value', $ticketEvents?->old_value)"
        required
    />

    <flux:input
        name="new_value"
        :label="__('New value')"
        :value="old('new_value', $ticketEvents?->new_value)"
        required
    />

    <div class="flex items-center gap-4">
        <flux:button
            type="submit"
            variant="primary"
            :class="$ticketEvents === null ? '!bg-emerald-600 !text-white hover:!bg-emerald-500 cursor-pointer' : '!bg-emerald-600 !text-white hover:!bg-emerald-500 cursor-pointer'"
        >
            {{ $ticketEvents === null ? __('Create ticket event') : __('Save changes') }}
        </flux:button>
        <flux:link :href="route('ticket-events.index')">{{ __('Cancel') }}</flux:link>
    </div>
</form>
