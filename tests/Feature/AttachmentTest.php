<?php

use App\Enums\MessageCategory;
use App\Models\Attachment;
use App\Models\Message;
use App\Models\Status;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('local');

    $this->actingAs(User::factory()->create());
});

function attachmentTestTicket(User $user): Ticket
{
    $status = Status::create(['name' => 'open']);

    return Ticket::create([
        'subject' => 'Attachment ticket',
        'requester_id' => $user->id,
        'assignee_id' => $user->id,
        'status' => $status->id,
    ]);
}

function attachmentTestFile(Ticket $ticket, ?Message $message = null, string $contents = 'file contents'): Attachment
{
    Storage::disk('local')->put('attachments/test.txt', $contents);

    return Attachment::create([
        'ticket_id' => $ticket->id,
        'message_id' => $message?->id,
        'file_name' => 'test.txt',
        'file_path' => 'attachments/test.txt',
        'file_size' => strlen($contents),
        'mime_type' => 'text/plain',
        'file_extension' => 'txt',
    ]);
}

function attachmentTestImage(Ticket $ticket, ?Message $message = null): Attachment
{
    Storage::disk('local')->put('attachments/test.png', 'image bytes');

    return Attachment::create([
        'ticket_id' => $ticket->id,
        'message_id' => $message?->id,
        'file_name' => 'test.png',
        'file_path' => 'attachments/test.png',
        'file_size' => 11,
        'mime_type' => 'image/png',
        'file_extension' => 'png',
    ]);
}

test('a ticket attachment can be downloaded', function () {
    /** @var User $user */
    $user = auth()->user();

    $ticket = attachmentTestTicket($user);
    $attachment = attachmentTestFile($ticket);

    $response = $this->get(route('attachments.download', $attachment))
        ->assertOk();

    expect($response->streamedContent())->toBe('file contents');
});

test('an attachment on a public message can be downloaded by another user', function () {
    /** @var User $author */
    $author = auth()->user();

    $ticket = attachmentTestTicket($author);

    $message = Message::create([
        'ticket_id' => $ticket->id,
        'author_id' => $author->id,
        'category' => MessageCategory::Public,
        'body' => 'Public message.',
        'email_message_id' => 'msg-attachment-public@example.com',
    ]);

    $attachment = attachmentTestFile($ticket, $message);

    $this->actingAs(User::factory()->create())
        ->get(route('attachments.download', $attachment))
        ->assertOk();
});

test('an attachment on an internal message is forbidden to other users', function () {
    /** @var User $author */
    $author = auth()->user();

    $ticket = attachmentTestTicket($author);

    $message = Message::create([
        'ticket_id' => $ticket->id,
        'author_id' => $author->id,
        'category' => MessageCategory::Internal,
        'body' => 'Internal message.',
        'email_message_id' => 'msg-attachment-internal@example.com',
    ]);

    $attachment = attachmentTestFile($ticket, $message);

    $this->actingAs(User::factory()->create())
        ->get(route('attachments.download', $attachment))
        ->assertForbidden();

    $this->actingAs($author)
        ->get(route('attachments.download', $attachment))
        ->assertOk();
});

test('a missing attachment file returns not found', function () {
    /** @var User $user */
    $user = auth()->user();

    $ticket = attachmentTestTicket($user);
    $attachment = attachmentTestFile($ticket);

    Storage::disk('local')->delete($attachment->file_path);

    $this->get(route('attachments.download', $attachment))
        ->assertNotFound();
});

test('deleting an attachment removes its file', function () {
    /** @var User $user */
    $user = auth()->user();

    $ticket = attachmentTestTicket($user);
    $attachment = attachmentTestFile($ticket);

    $attachment->delete();

    $this->assertDatabaseMissing('attachments', ['id' => $attachment->id]);
    Storage::disk('local')->assertMissing($attachment->file_path);
});

test('deleting a message deletes its attachments and files', function () {
    /** @var User $author */
    $author = auth()->user();

    $ticket = attachmentTestTicket($author);

    $message = Message::create([
        'ticket_id' => $ticket->id,
        'author_id' => $author->id,
        'category' => MessageCategory::Public,
        'body' => 'Message with attachment.',
        'email_message_id' => 'msg-attachment-delete@example.com',
    ]);

    $attachment = attachmentTestFile($ticket, $message);

    $message->delete();

    $this->assertDatabaseMissing('attachments', ['id' => $attachment->id]);
    Storage::disk('local')->assertMissing($attachment->file_path);
});

test('deleting a ticket deletes its attachments and files', function () {
    /** @var User $user */
    $user = auth()->user();

    $ticket = attachmentTestTicket($user);
    $attachment = attachmentTestFile($ticket);

    $ticket->delete();

    $this->assertDatabaseMissing('attachments', ['id' => $attachment->id]);
    Storage::disk('local')->assertMissing($attachment->file_path);
});

test('an image attachment can be viewed inline', function () {
    /** @var User $user */
    $user = auth()->user();

    $ticket = attachmentTestTicket($user);
    $attachment = attachmentTestImage($ticket);

    $this->get(route('attachments.inline', $attachment))
        ->assertOk()
        ->assertHeader('Content-Type', 'image/png');
});

test('a non image attachment cannot be viewed inline', function () {
    /** @var User $user */
    $user = auth()->user();

    $ticket = attachmentTestTicket($user);
    $attachment = attachmentTestFile($ticket);

    $this->get(route('attachments.inline', $attachment))
        ->assertNotFound();
});

test('an internal message image cannot be viewed inline by other users', function () {
    /** @var User $author */
    $author = auth()->user();

    $ticket = attachmentTestTicket($author);

    $message = Message::create([
        'ticket_id' => $ticket->id,
        'author_id' => $author->id,
        'category' => MessageCategory::Internal,
        'body' => 'Internal image.',
        'email_message_id' => 'msg-attachment-inline@example.com',
    ]);

    $attachment = attachmentTestImage($ticket, $message);

    $this->actingAs(User::factory()->create())
        ->get(route('attachments.inline', $attachment))
        ->assertForbidden();
});

test('the ticket page renders image attachments', function () {
    /** @var User $user */
    $user = auth()->user();

    $ticket = attachmentTestTicket($user);
    $attachment = attachmentTestImage($ticket);

    $this->get(route('tickets.show', $ticket))
        ->assertOk()
        ->assertSee('data-attachment-carousel', false)
        ->assertSee('<img', false)
        ->assertSee(route('attachments.inline', $attachment));
});
