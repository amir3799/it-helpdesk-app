<?php

use App\Enums\MessageCategory;
use App\Models\Message;
use App\Models\Status;
use App\Models\Ticket;
use App\Models\User;

function messageTestData(): array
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

test('messages can be listed', function () {
    ['user' => $user, 'ticket' => $ticket] = messageTestData();

    Message::create([
        'ticket_id' => $ticket->id,
        'author_id' => $user->id,
        'category' => MessageCategory::Public,
        'body' => 'I have tried restarting it.',
        'email_message_id' => 'msg-1@example.com',
    ]);

    $this->get(route('messages.index'))
        ->assertOk()
        ->assertSee('I have tried restarting it.');
});

test('a message can be created', function () {
    ['user' => $user, 'ticket' => $ticket] = messageTestData();

    $this->post(route('messages.store'), [
        'ticket_id' => $ticket->id,
        'author_id' => $user->id,
        'category' => MessageCategory::Public->value,
        'body' => 'I have tried restarting it.',
        'email_message_id' => 'msg-1@example.com',
    ])->assertRedirect(route('messages.index'));

    $this->assertDatabaseHas('messages', [
        'ticket_id' => $ticket->id,
        'author_id' => $user->id,
        'category' => 'public',
        'body' => 'I have tried restarting it.',
        'email_message_id' => 'msg-1@example.com',
    ]);
});

test('email message ids must be unique', function () {
    ['user' => $user, 'ticket' => $ticket] = messageTestData();

    Message::create([
        'ticket_id' => $ticket->id,
        'author_id' => $user->id,
        'category' => MessageCategory::Public,
        'body' => 'First message.',
        'email_message_id' => 'msg-1@example.com',
    ]);

    $this->post(route('messages.store'), [
        'ticket_id' => $ticket->id,
        'author_id' => $user->id,
        'category' => MessageCategory::Public->value,
        'body' => 'Second message.',
        'email_message_id' => 'msg-1@example.com',
    ])->assertSessionHasErrors('email_message_id');
});

test('a message can be updated', function () {
    ['user' => $user, 'ticket' => $ticket] = messageTestData();

    $message = Message::create([
        'ticket_id' => $ticket->id,
        'author_id' => $user->id,
        'category' => MessageCategory::Public,
        'body' => 'Old body.',
        'email_message_id' => 'msg-1@example.com',
    ]);

    $this->put(route('messages.update', $message), [
        'ticket_id' => $ticket->id,
        'author_id' => $user->id,
        'category' => MessageCategory::Internal->value,
        'body' => 'New body.',
        'email_message_id' => 'msg-1@example.com',
    ])->assertRedirect(route('messages.index'));

    $this->assertDatabaseHas('messages', [
        'id' => $message->id,
        'category' => 'internal',
        'body' => 'New body.',
    ]);
});

test('a message can be deleted', function () {
    ['user' => $user, 'ticket' => $ticket] = messageTestData();

    $message = Message::create([
        'ticket_id' => $ticket->id,
        'author_id' => $user->id,
        'category' => MessageCategory::Public,
        'body' => 'Body.',
        'email_message_id' => 'msg-1@example.com',
    ]);

    $this->delete(route('messages.destroy', $message))
        ->assertRedirect(route('messages.index'));

    $this->assertDatabaseMissing('messages', ['id' => $message->id]);
});
