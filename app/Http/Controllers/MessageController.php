<?php

namespace App\Http\Controllers;

use App\Actions\TicketNotifier;
use App\Enums\MessageCategory;
use App\Http\Controllers\Concerns\StoresAttachments;
use App\Models\Message;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class MessageController extends Controller
{
    use StoresAttachments;

    /**
     * Display a listing of the messages.
     */
    public function index(): View
    {
        /** @var User $user */
        $user = Auth::user();

        return view('messages.index', [
            'messages' => Message::visibleTo($user)->with(['author', 'ticket'])->latest()->paginate(15),
        ]);
    }

    /**
     * Show the form for creating a new message.
     */
    public function create(): View
    {
        return view('messages.create', [
            'tickets' => Ticket::orderBy('subject')->get(),
            'users' => User::orderBy('name')->get(),
            'categories' => MessageCategory::cases(),
        ]);
    }

    /**
     * Store a newly created message in storage.
     */
    public function store(Request $request, TicketNotifier $ticketNotifier): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        $this->validateAttachments($request);

        $message = Message::create($this->validateMessage($request));

        $this->storeAttachments($request, $message->ticket_id, $message->id);

        $ticketNotifier->messagePosted($message, $user);

        return redirect()->route('messages.index')->with('status', 'Message created.');
    }

    /**
     * Store a reply for the specified ticket.
     */
    public function storeReply(Request $request, Ticket $ticket, TicketNotifier $ticketNotifier): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        $this->validateAttachments($request);

        $attributes = $request->validate([
            'category' => ['required', Rule::enum(MessageCategory::class)],
            'body' => ['required', 'string'],
        ]);

        $message = Message::create([
            'ticket_id' => $ticket->id,
            'author_id' => $user->id,
            'email_message_id' => 'local-'.Str::uuid()->toString(),
            ...$attributes,
        ]);

        $this->storeAttachments($request, $ticket->id, $message->id);

        $ticketNotifier->messagePosted($message, $user);

        return redirect()->route('tickets.show', $ticket)->with('status', 'Reply added.');
    }

    /**
     * Update a reply from the ticket conversation.
     */
    public function updateReply(Request $request, Ticket $ticket, Message $message): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        abort_unless($message->ticket_id === $ticket->id, 404);
        $this->ensureVisible($message);
        abort_unless($message->author_id === $user->id, 403);

        $attributes = $request->validate([
            'body' => ['required', 'string'],
        ]);

        if ($message->body !== $attributes['body']) {
            $message->update($attributes);
        }

        return redirect()->route('tickets.show', $ticket)->with('status', 'Message updated.');
    }

    /**
     * Display the specified message.
     */
    public function show(Message $message): View
    {
        $this->ensureVisible($message);

        return view('messages.show', [
            'message' => $message->load(['author', 'ticket', 'attachments']),
        ]);
    }

    /**
     * Show the form for editing the specified message.
     */
    public function edit(Message $message): View
    {
        $this->ensureVisible($message);

        return view('messages.edit', [
            'message' => $message,
            'tickets' => Ticket::orderBy('subject')->get(),
            'users' => User::orderBy('name')->get(),
            'categories' => MessageCategory::cases(),
        ]);
    }

    /**
     * Update the specified message in storage.
     */
    public function update(Request $request, Message $message): RedirectResponse
    {
        $this->ensureVisible($message);

        $message->update($this->validateMessage($request, $message));

        return redirect()->route('messages.index')->with('status', 'Message updated.');
    }

    /**
     * Remove the specified message from storage.
     */
    public function destroy(Message $message): RedirectResponse
    {
        $this->ensureVisible($message);

        $message->delete();

        return redirect()->route('messages.index')->with('status', 'Message deleted.');
    }

    /**
     * Ensure the current user is allowed to see the message.
     */
    private function ensureVisible(Message $message): void
    {
        /** @var User $user */
        $user = Auth::user();

        abort_unless($message->isVisibleTo($user), 403);
    }

    /**
     * Validate the message attributes.
     *
     * @return array<string, mixed>
     */
    private function validateMessage(Request $request, ?Message $message = null): array
    {
        $uniqueEmailMessageId = Rule::unique(Message::class, 'email_message_id');

        if ($message !== null) {
            $uniqueEmailMessageId->ignore($message->getKey());
        }

        return $request->validate([
            'ticket_id' => ['required', 'uuid', Rule::exists('tickets', 'id')],
            'author_id' => ['required', 'uuid', Rule::exists('users', 'id')],
            'category' => ['required', Rule::enum(MessageCategory::class)],
            'body' => ['required', 'string'],
            'email_message_id' => ['required', 'string', 'max:255', $uniqueEmailMessageId],
        ]);
    }
}
