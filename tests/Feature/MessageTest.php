<?php

use App\Enums\MessageCategory;
use App\Models\Message;
use App\Models\Status;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

function messageTestData(): array
{
    $user = auth()->user();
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

test('internal messages are only listed for their author', function () {
    ['user' => $user, 'ticket' => $ticket] = messageTestData();
    $otherUser = User::factory()->create();

    Message::create([
        'ticket_id' => $ticket->id,
        'author_id' => $user->id,
        'category' => MessageCategory::Internal,
        'body' => 'My private note.',
        'email_message_id' => 'msg-mine@example.com',
    ]);

    Message::create([
        'ticket_id' => $ticket->id,
        'author_id' => $otherUser->id,
        'category' => MessageCategory::Internal,
        'body' => 'Their private note.',
        'email_message_id' => 'msg-theirs@example.com',
    ]);

    $this->get(route('messages.index'))
        ->assertOk()
        ->assertSee('My private note.')
        ->assertDontSee('Their private note.');
});

test('an internal message cannot be viewed or edited by another user', function () {
    ['user' => $user, 'ticket' => $ticket] = messageTestData();
    $otherUser = User::factory()->create();

    $message = Message::create([
        'ticket_id' => $ticket->id,
        'author_id' => $user->id,
        'category' => MessageCategory::Internal,
        'body' => 'Private note body.',
        'email_message_id' => 'msg-private@example.com',
    ]);

    $this->actingAs($otherUser)
        ->get(route('messages.show', $message))
        ->assertForbidden();

    $this->get(route('messages.edit', $message))
        ->assertForbidden();

    $this->put(route('messages.update', $message), [
        'ticket_id' => $ticket->id,
        'author_id' => $user->id,
        'category' => MessageCategory::Internal->value,
        'body' => 'Tampered note body.',
        'email_message_id' => 'msg-private@example.com',
    ])->assertForbidden();

    $this->delete(route('messages.destroy', $message))
        ->assertForbidden();

    $this->assertDatabaseHas('messages', [
        'id' => $message->id,
        'body' => 'Private note body.',
    ]);

    $this->actingAs($user)
        ->get(route('messages.show', $message))
        ->assertOk()
        ->assertSee('Private note body.');
});

test('public messages remain visible to other users', function () {
    ['user' => $user, 'ticket' => $ticket] = messageTestData();
    $otherUser = User::factory()->create();

    $message = Message::create([
        'ticket_id' => $ticket->id,
        'author_id' => $user->id,
        'category' => MessageCategory::Public,
        'body' => 'Public reply body.',
        'email_message_id' => 'msg-public@example.com',
    ]);

    $this->actingAs($otherUser)
        ->get(route('messages.show', $message))
        ->assertOk()
        ->assertSee('Public reply body.');
});

test('a reply can be added from a ticket page', function () {
    ['user' => $user, 'ticket' => $ticket] = messageTestData();
    $otherUser = User::factory()->create();

    $this->get(route('tickets.show', $ticket))
        ->assertOk()
        ->assertSee('Reply')
        ->assertSee(route('tickets.messages.store', $ticket));

    $this->post(route('tickets.messages.store', $ticket), [
        'category' => MessageCategory::Internal->value,
        'body' => 'Reply from ticket page.',
        'author_id' => $otherUser->id,
    ])->assertRedirect(route('tickets.show', $ticket));

    $this->assertDatabaseHas('messages', [
        'ticket_id' => $ticket->id,
        'author_id' => $user->id,
        'category' => 'internal',
        'body' => 'Reply from ticket page.',
    ]);

    $this->get(route('tickets.show', $ticket))
        ->assertOk()
        ->assertSee('Reply from ticket page.');
});

test('a ticket reply requires a body', function () {
    ['ticket' => $ticket] = messageTestData();

    $this->post(route('tickets.messages.store', $ticket), [
        'category' => MessageCategory::Public->value,
        'body' => '',
    ])->assertSessionHasErrors('body');

    $this->assertDatabaseMissing('messages', ['ticket_id' => $ticket->id]);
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

test('a user can edit their own message from a ticket page', function () {
    ['user' => $user, 'ticket' => $ticket] = messageTestData();

    $message = Message::create([
        'ticket_id' => $ticket->id,
        'author_id' => $user->id,
        'category' => MessageCategory::Public,
        'body' => 'Old body.',
        'email_message_id' => 'msg-editable@example.com',
    ]);

    $this->get(route('tickets.show', $ticket))
        ->assertOk()
        ->assertSee('Old body.')
        ->assertDontSee('edited')
        ->assertSee(route('tickets.messages.update', [$ticket, $message]));

    $this->travel(1)->second();

    $this->patch(route('tickets.messages.update', [$ticket, $message]), [
        'body' => 'Edited body.',
    ])->assertRedirect(route('tickets.show', $ticket));

    $this->assertDatabaseHas('messages', [
        'id' => $message->id,
        'body' => 'Edited body.',
    ]);

    $this->get(route('tickets.show', $ticket))
        ->assertOk()
        ->assertSee('Edited body.')
        ->assertSee('edited');
});

test("a user cannot edit another user's message from a ticket page", function () {
    ['ticket' => $ticket] = messageTestData();
    $otherUser = User::factory()->create();

    $message = Message::create([
        'ticket_id' => $ticket->id,
        'author_id' => $otherUser->id,
        'category' => MessageCategory::Public,
        'body' => 'Their body.',
        'email_message_id' => 'msg-not-mine@example.com',
    ]);

    $this->get(route('tickets.show', $ticket))
        ->assertOk()
        ->assertDontSee(route('tickets.messages.update', [$ticket, $message]));

    $this->patch(route('tickets.messages.update', [$ticket, $message]), [
        'body' => 'Tampered body.',
    ])->assertForbidden();

    $this->assertDatabaseHas('messages', [
        'id' => $message->id,
        'body' => 'Their body.',
    ]);
});

test('a ticket message edit requires a body', function () {
    ['user' => $user, 'ticket' => $ticket] = messageTestData();

    $message = Message::create([
        'ticket_id' => $ticket->id,
        'author_id' => $user->id,
        'category' => MessageCategory::Public,
        'body' => 'Original body.',
        'email_message_id' => 'msg-empty-edit@example.com',
    ]);

    $this->patch(route('tickets.messages.update', [$ticket, $message]), [
        'body' => '',
    ])->assertSessionHasErrors('body');

    $this->assertDatabaseHas('messages', [
        'id' => $message->id,
        'body' => 'Original body.',
    ]);
});

test('attachments can be uploaded with a message', function () {
    Storage::fake('local');

    ['user' => $user, 'ticket' => $ticket] = messageTestData();

    $this->post(route('messages.store'), [
        'ticket_id' => $ticket->id,
        'author_id' => $user->id,
        'category' => MessageCategory::Public->value,
        'body' => 'See the attached screenshot.',
        'email_message_id' => 'msg-with-attachment@example.com',
        'attachments' => [UploadedFile::fake()->create('screenshot.png', 50)],
    ])->assertRedirect(route('messages.index'));

    $message = Message::where('email_message_id', 'msg-with-attachment@example.com')->firstOrFail();
    $attachment = $message->attachments()->sole();

    expect($attachment->ticket_id)->toBe($ticket->id)
        ->and($attachment->file_name)->toBe('screenshot.png');

    Storage::disk('local')->assertExists($attachment->file_path);
});

test('attachments can be uploaded with a ticket reply', function () {
    Storage::fake('local');

    ['user' => $user, 'ticket' => $ticket] = messageTestData();

    $this->post(route('tickets.messages.store', $ticket), [
        'category' => MessageCategory::Public->value,
        'body' => 'Here is the log file.',
        'attachments' => [UploadedFile::fake()->create('log.txt', 10)],
    ])->assertRedirect(route('tickets.show', $ticket));

    $message = Message::where('body', 'Here is the log file.')->firstOrFail();
    $attachment = $message->attachments()->sole();

    expect($message->author_id)->toBe($user->id)
        ->and($attachment->ticket_id)->toBe($ticket->id)
        ->and($attachment->file_name)->toBe('log.txt');

    Storage::disk('local')->assertExists($attachment->file_path);
});
