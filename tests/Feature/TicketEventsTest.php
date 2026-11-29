<?php

use App\Models\Status;
use App\Models\Ticket;
use App\Models\TicketEvents;
use App\Models\User;

function ticketEventTestData(): array
{
    $user = User::factory()->create();
    $status = Status::create(['name' => 'open']);
    $ticket = Ticket::create([
        'subject' => 'Printer is broken',
        'requester_id' => $user->id,
        'assignee_id' => $user->id,
        'status' => $status->id,
    ]);

    return compact('user', 'ticket');
}

beforeEach(function () {
    $this->actingAs(User::factory()->create());
});

test('ticket events can be listed', function () {
    ['user' => $user, 'ticket' => $ticket] = ticketEventTestData();

    TicketEvents::create([
        'ticket_id' => $ticket->id,
        'actor_id' => $user->id,
        'field' => 'status',
        'old_value' => 'open',
        'new_value' => 'paused',
    ]);

    $this->get(route('ticket-events.index'))
        ->assertOk()
        ->assertSee('paused');
});

test('a ticket event can be created', function () {
    ['user' => $user, 'ticket' => $ticket] = ticketEventTestData();

    $this->post(route('ticket-events.store'), [
        'ticket_id' => $ticket->id,
        'actor_id' => $user->id,
        'field' => 'status',
        'old_value' => 'open',
        'new_value' => 'paused',
    ])->assertRedirect(route('ticket-events.index'));

    $this->assertDatabaseHas('ticket_events', [
        'ticket_id' => $ticket->id,
        'actor_id' => $user->id,
        'field' => 'status',
        'old_value' => 'open',
        'new_value' => 'paused',
    ]);
});

test('a ticket event can be updated', function () {
    ['user' => $user, 'ticket' => $ticket] = ticketEventTestData();

    $ticketEvent = TicketEvents::create([
        'ticket_id' => $ticket->id,
        'actor_id' => $user->id,
        'field' => 'status',
        'old_value' => 'open',
        'new_value' => 'paused',
    ]);

    $this->put(route('ticket-events.update', $ticketEvent), [
        'ticket_id' => $ticket->id,
        'actor_id' => $user->id,
        'field' => 'status',
        'old_value' => 'paused',
        'new_value' => 'resolved',
    ])->assertRedirect(route('ticket-events.index'));

    $this->assertDatabaseHas('ticket_events', [
        'id' => $ticketEvent->id,
        'new_value' => 'resolved',
    ]);
});

test('a ticket event can be deleted', function () {
    ['user' => $user, 'ticket' => $ticket] = ticketEventTestData();

    $ticketEvent = TicketEvents::create([
        'ticket_id' => $ticket->id,
        'actor_id' => $user->id,
        'field' => 'status',
        'old_value' => 'open',
        'new_value' => 'paused',
    ]);

    $this->delete(route('ticket-events.destroy', $ticketEvent))
        ->assertRedirect(route('ticket-events.index'));

    $this->assertDatabaseMissing('ticket_events', ['id' => $ticketEvent->id]);
});
