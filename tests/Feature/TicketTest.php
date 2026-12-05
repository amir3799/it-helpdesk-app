<?php

use App\Enums\MessageCategory;
use App\Models\Group;
use App\Models\Message;
use App\Models\Organization;
use App\Models\Status;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

function ticketTestData(): array
{
    $user = User::factory()->create();
    $status = Status::create(['name' => 'open']);
    $organization = Organization::create(['name' => 'Acme']);
    $group = Group::create(['name' => 'Support']);

    return compact('user', 'status', 'organization', 'group');
}

beforeEach(function () {
    $this->actingAs(User::factory()->agent()->create());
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

test('a ticket page displays its messages from latest to oldest', function () {
    ['user' => $user, 'status' => $status] = ticketTestData();
    $author = User::factory()->create(['name' => 'Conversation Author']);

    $ticket = Ticket::create([
        'subject' => 'Printer is broken',
        'requester_id' => $user->id,
        'assignee_id' => $user->id,
        'status' => $status->id,
    ]);

    $otherTicket = Ticket::create([
        'subject' => 'Unrelated ticket',
        'requester_id' => $user->id,
        'assignee_id' => $user->id,
        'status' => $status->id,
    ]);

    foreach ([
        ['body' => 'Oldest message.', 'minutesAgo' => 3, 'email_message_id' => 'msg-old@example.com'],
        ['body' => 'Newest message.', 'minutesAgo' => 1, 'email_message_id' => 'msg-new@example.com'],
        ['body' => 'Middle message.', 'minutesAgo' => 2, 'email_message_id' => 'msg-middle@example.com'],
    ] as $data) {
        $message = Message::create([
            'ticket_id' => $ticket->id,
            'author_id' => $author->id,
            'category' => MessageCategory::Public,
            'body' => $data['body'],
            'email_message_id' => $data['email_message_id'],
        ]);

        $message->created_at = now()->subMinutes($data['minutesAgo']);
        $message->save();
    }

    Message::create([
        'ticket_id' => $otherTicket->id,
        'author_id' => $author->id,
        'category' => MessageCategory::Public,
        'body' => 'Unrelated ticket message.',
        'email_message_id' => 'msg-unrelated@example.com',
    ]);

    $this->get(route('tickets.show', $ticket))
        ->assertOk()
        ->assertSeeInOrder(['Newest message.', 'Middle message.', 'Oldest message.'])
        ->assertSee('Conversation Author')
        ->assertDontSee('Unrelated ticket message.');
});

test('internal notes on a ticket are only visible to their author', function () {
    ['user' => $user, 'status' => $status] = ticketTestData();
    $noteAuthor = User::factory()->create();
    $otherUser = User::factory()->create();

    $ticket = Ticket::create([
        'subject' => 'Printer is broken',
        'requester_id' => $user->id,
        'assignee_id' => $user->id,
        'status' => $status->id,
    ]);

    Message::create([
        'ticket_id' => $ticket->id,
        'author_id' => $noteAuthor->id,
        'category' => MessageCategory::Internal,
        'body' => 'My private note body.',
        'email_message_id' => 'msg-my-note@example.com',
    ]);

    Message::create([
        'ticket_id' => $ticket->id,
        'author_id' => $otherUser->id,
        'category' => MessageCategory::Internal,
        'body' => 'Other private note body.',
        'email_message_id' => 'msg-other-note@example.com',
    ]);

    Message::create([
        'ticket_id' => $ticket->id,
        'author_id' => $otherUser->id,
        'category' => MessageCategory::Public,
        'body' => 'Public conversation body.',
        'email_message_id' => 'msg-public-reply@example.com',
    ]);

    $this->actingAs($noteAuthor)
        ->get(route('tickets.show', $ticket))
        ->assertOk()
        ->assertSee('My private note body.')
        ->assertDontSee('Other private note body.');

    $this->actingAs($otherUser)
        ->get(route('tickets.show', $ticket))
        ->assertOk()
        ->assertSee('Other private note body.')
        ->assertDontSee('My private note body.')
        ->assertSee('Public conversation body.');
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

test('a customer cannot delete their own ticket', function () {
    $status = Status::create(['name' => 'open']);
    $customer = User::factory()->customer()->create();
    $agent = User::factory()->agent()->create();

    $ticket = Ticket::create([
        'subject' => 'Customer ticket',
        'requester_id' => $customer->id,
        'assignee_id' => $agent->id,
        'status' => $status->id,
    ]);

    $this->actingAs($customer)
        ->delete(route('tickets.destroy', $ticket))
        ->assertForbidden();

    $this->assertDatabaseHas('tickets', ['id' => $ticket->id]);
});

test('tickets are separated into my tickets and other tickets', function () {
    ['status' => $status] = ticketTestData();
    /** @var User $currentUser */
    $currentUser = auth()->user();
    $otherUser = User::factory()->create();

    foreach ([
        ['subject' => 'Assigned to me', 'assigneeId' => $currentUser->id],
        ['subject' => 'Assigned to someone else', 'assigneeId' => $otherUser->id],
    ] as $data) {
        Ticket::create([
            'subject' => $data['subject'],
            'requester_id' => $currentUser->id,
            'assignee_id' => $data['assigneeId'],
            'status' => $status->id,
        ]);
    }

    $response = $this->get(route('tickets.index'))
        ->assertOk()
        ->assertSeeInOrder(['My Tickets', 'Assigned to me', 'Other Tickets', 'Assigned to someone else']);

    $content = (string) $response->getContent();

    expect(substr_count($content, 'Assigned to me'))->toBe(1)
        ->and(substr_count($content, 'Assigned to someone else'))->toBe(1);
});

test('customers only see tickets they requested on the tickets index', function () {
    ['status' => $status] = ticketTestData();
    $customer = User::factory()->customer()->create();
    $otherCustomer = User::factory()->customer()->create();
    $agent = User::factory()->agent()->create();

    Ticket::create([
        'subject' => 'Customer ticket',
        'requester_id' => $customer->id,
        'assignee_id' => $agent->id,
        'status' => $status->id,
    ]);

    Ticket::create([
        'subject' => 'Other customer ticket',
        'requester_id' => $otherCustomer->id,
        'assignee_id' => $agent->id,
        'status' => $status->id,
    ]);

    $response = $this->actingAs($customer)
        ->get(route('tickets.index'))
        ->assertOk()
        ->assertSee('Customer ticket')
        ->assertDontSee('Other customer ticket')
        ->assertDontSee('Other Tickets');

    expect((string) $response->getContent())->not->toContain('Other Tickets');
});

test('attachments can be uploaded with a ticket', function () {
    Storage::fake('local');

    ['user' => $user, 'status' => $status] = ticketTestData();

    $this->post(route('tickets.store'), [
        'subject' => 'Printer is broken',
        'requester_id' => $user->id,
        'assignee_id' => $user->id,
        'status' => $status->id,
        'attachments' => [UploadedFile::fake()->create('manual.pdf', 120)],
    ])->assertRedirect(route('tickets.index'));

    $ticket = Ticket::where('subject', 'Printer is broken')->firstOrFail();
    $attachment = $ticket->attachments()->sole();

    expect($attachment->file_name)->toBe('manual.pdf')
        ->and($attachment->message_id)->toBeNull()
        ->and($attachment->file_size)->toBe(120 * 1024)
        ->and($attachment->file_extension)->toBe('pdf')
        ->and($attachment->mime_type)->not->toBeEmpty();

    Storage::disk('local')->assertExists($attachment->file_path);
});

test('attachments larger than the limit are rejected', function () {
    Storage::fake('local');

    ['user' => $user, 'status' => $status] = ticketTestData();

    $this->post(route('tickets.store'), [
        'subject' => 'Printer is broken',
        'requester_id' => $user->id,
        'assignee_id' => $user->id,
        'status' => $status->id,
        'attachments' => [UploadedFile::fake()->create('huge.zip', 10241)],
    ])->assertSessionHasErrors('attachments.0');

    $this->assertDatabaseMissing('tickets', ['subject' => 'Printer is broken']);
});
