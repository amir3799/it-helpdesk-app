<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\TicketEvents;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TicketEventsController extends Controller
{
    /**
     * Display a listing of the ticket events.
     */
    public function index(): View
    {
        return view('ticket-events.index', [
            'ticketEvents' => TicketEvents::with(['ticket', 'actor'])->latest()->paginate(15),
        ]);
    }

    /**
     * Show the form for creating a new ticket event.
     */
    public function create(): View
    {
        return view('ticket-events.create', [
            'tickets' => Ticket::orderBy('subject')->get(),
            'users' => User::orderBy('name')->get(),
        ]);
    }

    /**
     * Store a newly created ticket event in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        TicketEvents::create($this->validateTicketEvents($request));

        return redirect()->route('ticket-events.index')->with('status', 'Ticket event created.');
    }

    /**
     * Display the specified ticket event.
     */
    public function show(TicketEvents $ticketEvents): View
    {
        return view('ticket-events.show', [
            'ticketEvents' => $ticketEvents->load(['ticket', 'actor']),
        ]);
    }

    /**
     * Show the form for editing the specified ticket event.
     */
    public function edit(TicketEvents $ticketEvents): View
    {
        return view('ticket-events.edit', [
            'ticketEvents' => $ticketEvents,
            'tickets' => Ticket::orderBy('subject')->get(),
            'users' => User::orderBy('name')->get(),
        ]);
    }

    /**
     * Update the specified ticket event in storage.
     */
    public function update(Request $request, TicketEvents $ticketEvents): RedirectResponse
    {
        $ticketEvents->update($this->validateTicketEvents($request));

        return redirect()->route('ticket-events.index')->with('status', 'Ticket event updated.');
    }

    /**
     * Remove the specified ticket event from storage.
     */
    public function destroy(TicketEvents $ticketEvents): RedirectResponse
    {
        $ticketEvents->delete();

        return redirect()->route('ticket-events.index')->with('status', 'Ticket event deleted.');
    }

    /**
     * Validate the ticket event attributes.
     *
     * @return array<string, mixed>
     */
    private function validateTicketEvents(Request $request): array
    {
        return $request->validate([
            'ticket_id' => ['required', 'uuid', Rule::exists('tickets', 'id')],
            'actor_id' => ['required', 'uuid', Rule::exists('users', 'id')],
            'field' => ['required', 'string', 'max:255'],
            'old_value' => ['required', 'string'],
            'new_value' => ['required', 'string'],
        ]);
    }
}
