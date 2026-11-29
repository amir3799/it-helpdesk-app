<?php

use App\Enums\MessageCategory;
use App\Enums\UserRole;
use App\Models\Message;
use App\Models\Status;
use App\Models\Ticket;
use App\Models\TicketEvents;
use App\Models\User;

function dashboardMessage(string $body, Ticket $ticket, User $author): void
{
    Message::create([
        'ticket_id' => $ticket->id,
        'author_id' => $author->id,
        'category' => MessageCategory::Public,
        'body' => $body,
        'email_message_id' => fake()->unique()->safeEmail(),
    ]);
}

test('guests are redirected to the login page', function () {
    $response = $this->get(route('dashboard'));
    $response->assertRedirect(route('login'));
});

test('authenticated users can visit the dashboard', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $response = $this->get(route('dashboard'));
    $response->assertOk();
});

test('agents only see tickets events and messages assigned to them', function () {
    $agent = User::factory()->agent()->create();
    $otherAgent = User::factory()->agent()->create();
    $customer = User::factory()->customer()->create();
    $openStatus = Status::create(['name' => 'open']);
    $resolvedStatus = Status::create(['name' => 'resolved']);

    $assignedTicket = Ticket::create([
        'subject' => 'Assigned Laptop Issue',
        'requester_id' => $customer->id,
        'assignee_id' => $agent->id,
        'status' => $openStatus->id,
    ]);

    $otherTicket = Ticket::create([
        'subject' => 'Other Agent Ticket',
        'requester_id' => $customer->id,
        'assignee_id' => $otherAgent->id,
        'status' => $openStatus->id,
    ]);

    Ticket::create([
        'subject' => 'Resolved Agent Ticket',
        'requester_id' => $customer->id,
        'assignee_id' => $agent->id,
        'status' => $resolvedStatus->id,
    ]);

    TicketEvents::create([
        'ticket_id' => $assignedTicket->id,
        'actor_id' => $agent->id,
        'field' => 'status',
        'old_value' => 'open',
        'new_value' => 'paused',
    ]);

    TicketEvents::create([
        'ticket_id' => $otherTicket->id,
        'actor_id' => $otherAgent->id,
        'field' => 'status',
        'old_value' => 'open',
        'new_value' => 'resolved',
    ]);

    dashboardMessage('Assigned conversation', $assignedTicket, $customer);
    dashboardMessage('Other conversation', $otherTicket, $customer);

    $this->actingAs($agent)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSee('Assigned Laptop Issue')
        ->assertSee('paused')
        ->assertSee('Assigned conversation')
        ->assertDontSee('Other Agent Ticket')
        ->assertDontSee('Resolved Agent Ticket')
        ->assertDontSee('resolved')
        ->assertDontSee('Other conversation');
});

test('customers only see their own tickets events and messages', function () {
    $customer = User::factory()->customer()->create();
    $otherCustomer = User::factory()->customer()->create();
    $agent = User::factory()->agent()->create();
    $status = Status::create(['name' => 'open']);

    $ownTicket = Ticket::create([
        'subject' => 'My Dashboard Ticket',
        'requester_id' => $customer->id,
        'assignee_id' => $agent->id,
        'status' => $status->id,
    ]);

    $otherTicket = Ticket::create([
        'subject' => 'Someone Else Ticket',
        'requester_id' => $otherCustomer->id,
        'assignee_id' => $agent->id,
        'status' => $status->id,
    ]);

    TicketEvents::create([
        'ticket_id' => $ownTicket->id,
        'actor_id' => $agent->id,
        'field' => 'status',
        'old_value' => 'open',
        'new_value' => 'paused',
    ]);

    TicketEvents::create([
        'ticket_id' => $otherTicket->id,
        'actor_id' => $agent->id,
        'field' => 'status',
        'old_value' => 'open',
        'new_value' => 'resolved',
    ]);

    dashboardMessage('My own conversation', $ownTicket, $customer);
    dashboardMessage('Private conversation', $otherTicket, $otherCustomer);

    $this->actingAs($customer)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSee('My Dashboard Ticket')
        ->assertSee('paused')
        ->assertSee('My own conversation')
        ->assertDontSee('Someone Else Ticket')
        ->assertDontSee('resolved')
        ->assertDontSee('Private conversation');
});

test('supervisors and admins see all dashboard activity', function (UserRole $role) {
    $viewer = User::factory()->create(['role' => $role, 'name' => ' privileged viewer ']);
    $customer = User::factory()->customer()->create();
    $agent = User::factory()->agent()->create();
    $status = Status::create(['name' => 'open']);

    $ticket = Ticket::create([
        'subject' => 'All Access Ticket',
        'requester_id' => $customer->id,
        'assignee_id' => $agent->id,
        'status' => $status->id,
    ]);

    dashboardMessage('Visible conversation', $ticket, $customer);

    $this->actingAs($viewer)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSee('All Access Ticket')
        ->assertSee('Visible conversation');
})->with([UserRole::Supervisor, UserRole::Admin]);
