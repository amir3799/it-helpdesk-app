<?php

use App\Models\Group;
use App\Models\Organization;
use App\Models\Status;
use App\Models\Ticket;
use App\Models\User;

function ticketTestData(): array
{
    $user = User::factory()->create();
    $status = Status::create(['name' => 'open']);
    $organization = Organization::create(['name' => 'Acme']);
    $group = Group::create(['name' => 'Support']);

    return compact('user', 'status', 'organization', 'group');
}

beforeEach(function () {
    $this->actingAs(User::factory()->create());
});

test('tickets can be listed', function () {
    ['user' => $user, 'status' => $status] = ticketTestData();

    $ticket = Ticket::create([
        'subject' => 'Printer is broken',
        'requester_id' => $user->id,
        'assignee_id' => $user->id,
        'status' => $status->id,
    ]);

    $this->get(route('tickets.index'))
        ->assertOk()
        ->assertSee('Printer is broken');
});

test('a ticket can be created', function () {
    ['user' => $user, 'status' => $status, 'organization' => $organization, 'group' => $group] = ticketTestData();

    $this->post(route('tickets.store'), [
        'subject' => 'Printer is broken',
        'requester_id' => $user->id,
        'assignee_id' => $user->id,
        'organization_id' => $organization->id,
        'group_id' => $group->id,
        'status' => $status->id,
    ])->assertRedirect(route('tickets.index'));

    $this->assertDatabaseHas('tickets', [
        'subject' => 'Printer is broken',
        'requester_id' => $user->id,
        'assignee_id' => $user->id,
        'organization_id' => $organization->id,
        'group_id' => $group->id,
        'status' => $status->id,
    ]);
});

test('a ticket can be updated', function () {
    ['user' => $user, 'status' => $status] = ticketTestData();

    $ticket = Ticket::create([
        'subject' => 'Printer is broken',
        'requester_id' => $user->id,
        'assignee_id' => $user->id,
        'status' => $status->id,
    ]);

    $this->put(route('tickets.update', $ticket), [
        'subject' => 'Printer is fixed',
        'requester_id' => $user->id,
        'assignee_id' => $user->id,
        'status' => $status->id,
    ])->assertRedirect(route('tickets.index'));

    $this->assertDatabaseHas('tickets', [
        'id' => $ticket->id,
        'subject' => 'Printer is fixed',
    ]);
});

test('a ticket can be deleted', function () {
    ['user' => $user, 'status' => $status] = ticketTestData();

    $ticket = Ticket::create([
        'subject' => 'Printer is broken',
        'requester_id' => $user->id,
        'assignee_id' => $user->id,
        'status' => $status->id,
    ]);

    $this->delete(route('tickets.destroy', $ticket))
        ->assertRedirect(route('tickets.index'));

    $this->assertDatabaseMissing('tickets', ['id' => $ticket->id]);
});
