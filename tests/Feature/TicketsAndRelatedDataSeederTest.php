<?php

use App\Enums\MessageCategory;
use App\Models\Group;
use App\Models\Message;
use App\Models\Ticket;
use App\Models\TicketEvents;
use Database\Seeders\StatusSeeder;
use Database\Seeders\TicketsAndRelatedDataSeeder;
use Database\Seeders\UsersAndOrganizationsSeeder;

test('ticket data seeder creates linked groups tickets messages and events', function () {
    $this->seed(StatusSeeder::class);
    $this->seed(UsersAndOrganizationsSeeder::class);

    $this->seed(TicketsAndRelatedDataSeeder::class);

    expect(Group::query()->whereIn('name', ['Support', 'Engineering', 'Billing', 'Onboarding'])->count())->toBe(4);

    $ticket = Ticket::query()->where('subject', 'Laptop will not connect to Wi-Fi')->sole();

    expect($ticket->requester->email)->toBe('customer.acme@example.com')
        ->and($ticket->assignee->email)->toBe('agent.acme@example.com')
        ->and($ticket->organization->name)->toBe('Acme Corp')
        ->and($ticket->group->name)->toBe('Support')
        ->and($ticket->statusRecord->name)->toBe('open');

    expect($ticket->messages()->where('category', MessageCategory::Public->value)->exists())->toBeTrue()
        ->and($ticket->messages()->where('category', MessageCategory::Internal->value)->exists())->toBeTrue();

    expect(TicketEvents::query()
        ->where('ticket_id', $ticket->id)
        ->where('field', 'status')
        ->where('old_value', 'open')
        ->where('new_value', 'in_progress')
        ->exists())->toBeTrue();
});

test('ticket data seeder can be run more than once', function () {
    $this->seed(StatusSeeder::class);
    $this->seed(UsersAndOrganizationsSeeder::class);
    $this->seed(TicketsAndRelatedDataSeeder::class);

    $counts = [
        Group::query()->count(),
        Ticket::query()->count(),
        Message::query()->count(),
        TicketEvents::query()->count(),
    ];

    $this->seed(TicketsAndRelatedDataSeeder::class);

    expect([
        Group::query()->count(),
        Ticket::query()->count(),
        Message::query()->count(),
        TicketEvents::query()->count(),
    ])->toBe($counts);
});
