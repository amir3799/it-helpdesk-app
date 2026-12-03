<form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="flex max-w-2xl flex-col gap-6">
    @csrf
    @method($method)

    <flux:select name="ticket_id" :label="__('Ticket')" :placeholder="__('Select a ticket')" required>
        @foreach ($tickets as $ticket)
            <option value="{{ $ticket->id }}" @selected(old('ticket_id', $message?->ticket_id) === $ticket->id)>{{ $ticket->subject }}</option>
        @endforeach
    </flux:select>

    <flux:select name="author_id" :label="__('Author')" :placeholder="__('Select an author')" required>
        @foreach ($users as $user)
            <option value="{{ $user->id }}" @selected(old('author_id', $message?->author_id) === $user->id)>{{ $user->name }}</option>
        @endforeach
    </flux:select>

    <flux:select name="category" :label="__('Category')" :placeholder="__('Select a category')" required>
        @foreach ($categories as $category)
            <option value="{{ $category->value }}" @selected(old('category', $message?->category?->value) === $category->value)>{{ $category->value }}</option>
        @endforeach
    </flux:select>

    <flux:input
        name="body"
        :label="__('Body')"
        :value="old('body', $message?->body)"
        required
    />

    <flux:input
        name="email_message_id"
        :label="__('Email message ID')"
        :value="old('email_message_id', $message?->email_message_id)"
        required
    />

    @if ($message === null)
        <div>
            <flux:input type="file" name="attachments[]" :label="__('Attachments')" multiple />
            <flux:error name="attachments.*" />
        </div>
    @endif

    <div class="flex items-center gap-4">
        <flux:button
            type="submit"
            variant="primary"
            :class="$message === null ? '!bg-emerald-600 !text-white hover:!bg-emerald-500 cursor-pointer' : '!bg-emerald-600 !text-white hover:!bg-emerald-500 cursor-pointer'"
        >
            {{ $message === null ? __('Create message') : __('Save changes') }}
        </flux:button>
        <flux:link :href="route('messages.index')">{{ __('Cancel') }}</flux:link>
    </div>
</form>
