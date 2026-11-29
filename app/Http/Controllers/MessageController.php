<?php

namespace App\Http\Controllers;

use App\Enums\MessageCategory;
use App\Models\Message;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MessageController extends Controller
{
    /**
     * Display a listing of the messages.
     */
    public function index(): View
    {
        return view('messages.index', [
            'messages' => Message::with(['author', 'ticket'])->latest()->paginate(15),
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
    public function store(Request $request): RedirectResponse
    {
        Message::create($this->validateMessage($request));

        return redirect()->route('messages.index')->with('status', 'Message created.');
    }

    /**
     * Display the specified message.
     */
    public function show(Message $message): View
    {
        return view('messages.show', [
            'message' => $message->load(['author', 'ticket']),
        ]);
    }

    /**
     * Show the form for editing the specified message.
     */
    public function edit(Message $message): View
    {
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
        $message->update($this->validateMessage($request, $message));

        return redirect()->route('messages.index')->with('status', 'Message updated.');
    }

    /**
     * Remove the specified message from storage.
     */
    public function destroy(Message $message): RedirectResponse
    {
        $message->delete();

        return redirect()->route('messages.index')->with('status', 'Message deleted.');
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
