<?php

namespace App\Actions;

use App\Enums\MessageCategory;
use App\Jobs\SendEmail;
use App\Models\Group;
use App\Models\Message;
use App\Models\Organization;
use App\Models\Status;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Support\Collection;

class TicketNotifier
{
    /**
     * Notify the people involved in a ticket that its information changed.
     *
     * @param  array<string, array{old: mixed, new: mixed}>  $changes
     */
    public function ticketUpdated(Ticket $ticket, ?User $actor, array $changes): void
    {
        if ($changes === []) {
            return;
        }

        $ticket->loadMissing(['requester', 'assignee', 'statusRecord', 'organization', 'group']);

        $lines = [];
        foreach ($changes as $field => $values) {
            $lines[] = '- '.$this->formatChange($ticket, $field, $values['old'], $values['new']);
        }

        $this->notifyParticipants(
            ticket: $ticket,
            actor: $actor,
            subject: "Ticket updated: {$ticket->subject}",
            body: "Ticket \"{$ticket->subject}\" was updated.\n\nChanges:\n".implode("\n", $lines),
        );
    }

    /**
     * Notify the people involved in a ticket that a new message was posted.
     */
    public function messagePosted(Message $message, ?User $actor = null): void
    {
        if ($message->category === MessageCategory::Internal) {
            return;
        }

        $message->loadMissing(['author', 'ticket.requester', 'ticket.assignee']);

        $author = $actor ?? $message->author;
        $ticket = $message->ticket;

        $this->notifyParticipants(
            ticket: $ticket,
            actor: $author,
            subject: "New message on ticket: {$ticket->subject}",
            body: "{$author->name} posted a new message on ticket \"{$ticket->subject}\":\n\n{$message->body}",
        );
    }

    /**
     * Send the notification to the requester and assignee, excluding the actor.
     */
    private function notifyParticipants(
        Ticket $ticket,
        ?User $actor,
        string $subject,
        string $body,
    ): void {
        $ticket->loadMissing(['requester', 'assignee']);

        $this->participants($ticket)
            ->reject(fn (User $participant): bool => $actor !== null && $participant->is($actor))
            ->each(function (User $participant) use ($ticket, $subject, $body): void {
                SendEmail::dispatch(
                    to: $participant->email,
                    subject: $subject,
                    body: "Hello {$participant->name},\n\n{$body}\n\nView the ticket: ".route('tickets.show', $ticket),
                    toName: $participant->name,
                );
            });
    }

    /**
     * Get the unique users involved in the ticket.
     *
     * @return Collection<int, User>
     */
    private function participants(Ticket $ticket): Collection
    {
        /** @var Collection<int, User> $participants */
        $participants = collect([$ticket->requester, $ticket->assignee])
            ->filter()
            ->unique('id')
            ->values();

        return $participants;
    }

    /**
     * Format a field change for the notification body.
     */
    private function formatChange(Ticket $ticket, string $field, mixed $old, mixed $new): string
    {
        $label = match ($field) {
            'subject' => 'Subject',
            'requester_id' => 'Requester',
            'assignee_id' => 'Assignee',
            'organization_id' => 'Organization',
            'group_id' => 'Group',
            'status' => 'Status',
            default => ucfirst(str_replace('_', ' ', $field)),
        };

        return "{$label}: ".$this->displayValue($field, $old).' -> '.$this->displayValue($field, $new);
    }

    /**
     * Resolve a field value to a human-readable label.
     */
    private function displayValue(string $field, mixed $value): string
    {
        if ($value === null || $value === '') {
            return 'None';
        }

        return match ($field) {
            'status' => Status::query()->whereKey((string) $value)->value('name') ?? (string) $value,
            'requester_id', 'assignee_id' => User::query()->whereKey((string) $value)->value('name') ?? (string) $value,
            'organization_id' => Organization::query()->whereKey((string) $value)->value('name') ?? (string) $value,
            'group_id' => Group::query()->whereKey((string) $value)->value('name') ?? (string) $value,
            default => (string) $value,
        };
    }
}
