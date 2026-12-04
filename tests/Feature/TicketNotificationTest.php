<?php

use App\Enums\MessageCategory;
use App\Jobs\SendEmail;
use App\Models\Status;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Support\Facades\Queue;

function ticketNotificationTicket(User $requester, User $assignee, Status $status): Ticket
{
    return Ticket::create([
        'subject' => 'Printer is broken',
        'requester_id' => $requester->id,
        'assignee_id' => $assignee->id,
        'status' => $status->id,
    ]);
}

test('changes to ticket information notify everyone involved except the actor', function () {
    Queue::fake();

    $requester = User::factory()->create(['name' => 'Requester']);
    $assignee = User::factory()->create(['name' => 'Assignee']);
    $actor = User::factory()->create(['name' => 'Actor']);
    $open = Status::create(['name' => 'open']);
    $closed = Status::create(['name' => 'closed']);
    $ticket = ticketNotificationTicket($requester, $assignee, $open);

    $this->actingAs($actor)
        ->put(route('tickets.update', $ticket), [
            'subject' => 'Printer is fixed',
            'requester_id' => $requester->id,
            'assignee_id' => $assignee->id,
            'organization_id' => null,
            'group_id' => null,
            'status' => $closed->id,
        ])->assertRedirect(route('tickets.index'));

    Queue::assertPushed(SendEmail::class, 2);
    Queue::assertPushed(SendEmail::class, fn (SendEmail $job): bool => $job->to === $requester->email
        && $job->toName === 'Requester'
        && $job->subject === 'Ticket updated: Printer is fixed'
        && str_contains($job->body, 'Ticket "Printer is fixed" was updated.')
        && str_contains($job->body, 'Subject: Printer is broken -> Printer is fixed')
        && str_contains($job->body, 'Status: open -> closed'));
    Queue::assertPushed(SendEmail::class, fn (SendEmail $job): bool => $job->to === $assignee->email);
    Queue::assertNotPushed(SendEmail::class, fn (SendEmail $job): bool => $job->to === $actor->email);
});

test('a ticket update without changes sends no notifications', function () {
    Queue::fake();

    $user = User::factory()->create();
    $status = Status::create(['name' => 'open']);
    $ticket = ticketNotificationTicket($user, $user, $status);

    $this->actingAs($user)
        ->put(route('tickets.update', $ticket), [
            'subject' => 'Printer is broken',
            'requester_id' => $user->id,
            'assignee_id' => $user->id,
            'organization_id' => null,
            'group_id' => null,
            'status' => $status->id,
        ])->assertRedirect(route('tickets.index'));

    Queue::assertNotPushed(SendEmail::class);
});

test('one notification is sent when the requester is also the assignee', function () {
    Queue::fake();

    $user = User::factory()->create();
    $actor = User::factory()->create();
    $status = Status::create(['name' => 'open']);
    $ticket = ticketNotificationTicket($user, $user, $status);

    $this->actingAs($actor)
        ->put(route('tickets.update', $ticket), [
            'subject' => 'Printer is fixed',
            'requester_id' => $user->id,
            'assignee_id' => $user->id,
            'status' => $status->id,
        ])->assertRedirect(route('tickets.index'));

    Queue::assertPushed(SendEmail::class, 1);
});

test('a public reply notifies other participants but not the author', function () {
    Queue::fake();

    $requester = User::factory()->create();
    $assignee = User::factory()->create();
    $status = Status::create(['name' => 'open']);
    $ticket = ticketNotificationTicket($requester, $assignee, $status);

    $this->actingAs($requester)
        ->post(route('tickets.messages.store', $ticket), [
            'category' => MessageCategory::Public->value,
            'body' => 'I tried restarting the printer.',
        ])->assertRedirect(route('tickets.show', $ticket));

    Queue::assertPushed(SendEmail::class, 1);
    Queue::assertPushed(SendEmail::class, fn (SendEmail $job): bool => $job->to === $assignee->email
        && str_contains($job->subject, 'New message on ticket')
        && str_contains($job->body, 'I tried restarting the printer.'));
    Queue::assertNotPushed(SendEmail::class, fn (SendEmail $job): bool => $job->to === $requester->email);
});

test('an internal note does not notify other participants', function () {
    Queue::fake();

    $requester = User::factory()->create();
    $assignee = User::factory()->create();
    $status = Status::create(['name' => 'open']);
    $ticket = ticketNotificationTicket($requester, $assignee, $status);

    $this->actingAs($requester)
        ->post(route('tickets.messages.store', $ticket), [
            'category' => MessageCategory::Internal->value,
            'body' => 'A private note.',
        ])->assertRedirect(route('tickets.show', $ticket));

    Queue::assertNotPushed(SendEmail::class);
});

test('a message created from the messages page notifies the ticket participants', function () {
    Queue::fake();

    $requester = User::factory()->create();
    $assignee = User::factory()->create();
    $status = Status::create(['name' => 'open']);
    $ticket = ticketNotificationTicket($requester, $assignee, $status);

    $this->actingAs(User::factory()->create())
        ->post(route('messages.store'), [
            'ticket_id' => $ticket->id,
            'author_id' => $requester->id,
            'category' => MessageCategory::Public->value,
            'body' => 'An agent replied.',
            'email_message_id' => 'msg-notification@example.com',
        ])->assertRedirect(route('messages.index'));

    Queue::assertPushed(SendEmail::class, 2);
    Queue::assertPushed(SendEmail::class, fn (SendEmail $job): bool => $job->to === $requester->email);
    Queue::assertPushed(SendEmail::class, fn (SendEmail $job): bool => $job->to === $assignee->email);
});
