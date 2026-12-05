<?php

namespace App\Http\Controllers;

use App\Actions\TicketNotifier;
use App\Enums\MessageCategory;
use App\Http\Controllers\Concerns\StoresAttachments;
use App\Models\Group;
use App\Models\Organization;
use App\Models\Status;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class TicketController extends Controller
{
    use StoresAttachments;

    /**
     * Display a listing of the tickets.
     */
    public function index(): View
    {
        /** @var User $user */
        $user = Auth::user();

        $relations = ['requester', 'assignee', 'organization', 'group', 'statusRecord'];

        if ($user->isCustomer()) {
            return view('tickets.index', [
                'tickets' => Ticket::with($relations)
                    ->where('requester_id', $user->id)
                    ->latest()
                    ->paginate(15),
            ]);
        }

        return view('tickets.index', [
            'myTickets' => Ticket::with($relations)
                ->where('assignee_id', $user->id)
                ->latest()
                ->paginate(15, ['*'], 'myTicketsPage'),
            'otherTickets' => Ticket::with($relations)
                ->where('assignee_id', '!=', $user->id)
                ->latest()
                ->paginate(15, ['*'], 'otherTicketsPage'),
        ]);
    }

    /**
     * Show the form for creating a new ticket.
     */
    public function create(): View
    {
        return view('tickets.create', [
            'users' => User::orderBy('name')->get(),
            'organizations' => Organization::orderBy('name')->get(),
            'groups' => Group::orderBy('name')->get(),
            'statuses' => Status::orderBy('name')->get(),
        ]);
    }

    /**
     * Store a newly created ticket in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $this->validateAttachments($request);

        $ticket = Ticket::create($this->validateTicket($request));

        $this->storeAttachments($request, $ticket->id);

        return redirect()->route('tickets.index')->with('status', 'Ticket created.');
    }

    /**
     * Display the specified ticket.
     */
    public function show(Ticket $ticket): View
    {
        /** @var User $user */
        $user = Auth::user();

        return view('tickets.show', [
            'ticket' => $ticket->load([
                'requester',
                'assignee',
                'organization',
                'group',
                'statusRecord',
                'attachments',
                'messages' => fn (HasMany $query) => $query->with(['author', 'attachments'])->visibleTo($user)->latest(),
            ]),
            'categories' => MessageCategory::cases(),
            'defaultCategory' => MessageCategory::Public->value,
        ]);
    }

    /**
     * Show the form for editing the specified ticket.
     */
    public function edit(Ticket $ticket): View
    {
        return view('tickets.edit', [
            'ticket' => $ticket,
            'users' => User::orderBy('name')->get(),
            'organizations' => Organization::orderBy('name')->get(),
            'groups' => Group::orderBy('name')->get(),
            'statuses' => Status::orderBy('name')->get(),
        ]);
    }

    /**
     * Update the specified ticket in storage.
     */
    public function update(Request $request, Ticket $ticket, TicketNotifier $ticketNotifier): RedirectResponse
    {
        $validated = $this->validateTicket($request);

        $ticket->fill($validated);
        $changes = collect($ticket->getDirty())
            ->mapWithKeys(fn (mixed $new, string $field): array => [
                $field => [
                    'old' => $ticket->getOriginal($field),
                    'new' => $new,
                ],
            ])
            ->all();

        $ticket->save();

        /** @var User $user */
        $user = Auth::user();
        $ticketNotifier->ticketUpdated($ticket, $user, $changes);

        return redirect()->route('tickets.index')->with('status', 'Ticket updated.');
    }

    /**
     * Remove the specified ticket from storage.
     */
    public function destroy(Ticket $ticket): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        if ($user->isCustomer()) {
            abort(403);
        }

        $ticket->delete();

        return redirect()->route('tickets.index')->with('status', 'Ticket deleted.');
    }

    /**
     * Validate the ticket attributes.
     *
     * @return array<string, mixed>
     */
    private function validateTicket(Request $request): array
    {
        return $request->validate([
            'subject' => ['required', 'string', 'max:255'],
            'requester_id' => ['required', 'uuid', Rule::exists('users', 'id')],
            'organization_id' => ['nullable', 'uuid', Rule::exists('organizations', 'id')],
            'group_id' => ['nullable', 'uuid', Rule::exists('groups', 'id')],
            'assignee_id' => ['required', 'uuid', Rule::exists('users', 'id')],
            'status' => ['required', 'uuid', Rule::exists('statuses', 'id')],
        ]);
    }
}
